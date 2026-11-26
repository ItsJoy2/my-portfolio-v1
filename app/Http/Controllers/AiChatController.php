<?php

namespace App\Http\Controllers;

use App\Mail\ChatHandoffAlert;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Setting;
use App\Services\PortfolioAiClient;
use App\Services\PortfolioContextBuilder;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use JsonException;
use LogicException;
use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AiChatController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $conversation = $this->currentConversation($request);
        $afterId = null;

        if ($request->has('after_id')) {
            $validated = $request->validate([
                'after_id' => ['required', 'integer', 'min:0'],
            ]);
            $afterId = (int) $validated['after_id'];
        }

        return $this->conversationResponse($conversation, $afterId);
    }

    public function storeMessage(
        Request $request,
        PortfolioContextBuilder $contextBuilder,
        PortfolioAiClient $aiClient,
    ): JsonResponse {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);
        $conversation = $this->currentConversation($request);
        $this->updateGuestName($conversation, $request, $validated['name'] ?? null);

        if ($conversation->status === 'resolved') {
            $conversation->update(['status' => 'open']);
        }

        $text = trim($validated['message']);
        $conversation->messages()->create([
            'message' => $text,
            'sender_type' => 'user',
            'is_read' => false,
        ]);

        if ($this->requestsHuman($text)) {
            $whatsappUrl = $this->requestHandoff($conversation);

            return $this->conversationResponse($conversation->refresh(), whatsappUrl: $whatsappUrl);
        }

        $settings = Setting::query()->first();

        if ($settings?->ai_chat_enabled && $conversation->status === 'open') {
            try {
                $messages = $conversation->messages()
                    ->latest('id')
                    ->limit(12)
                    ->get()
                    ->reverse()
                    ->values();
                $reply = $aiClient->reply($settings, $contextBuilder->systemPrompt(), $messages);

                $conversation->messages()->create([
                    'message' => $reply,
                    'sender_type' => 'ai',
                    'is_read' => true,
                ]);
            } catch (HttpClientException|RuntimeException|LogicException|JsonException $exception) {
                Log::warning('AI chat reply failed.', [
                    'conversation_id' => $conversation->id,
                    'provider' => $settings->ai_provider,
                    'exception' => $exception->getMessage(),
                ]);

                $conversation->messages()->create([
                    'message' => __('The AI assistant is temporarily unavailable. Your message is saved; please try again or request human support.'),
                    'sender_type' => 'ai',
                    'is_read' => true,
                ]);
            }
        }

        return $this->conversationResponse($conversation->refresh());
    }

    public function handoff(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
        ]);
        $conversation = $this->currentConversation($request);
        $this->updateGuestName($conversation, $request, $validated['name'] ?? null);
        $conversation->messages()->create([
            'message' => 'I would like to talk to a person.',
            'sender_type' => 'user',
            'is_read' => false,
        ]);
        $whatsappUrl = $this->requestHandoff($conversation);

        return $this->conversationResponse($conversation->refresh(), whatsappUrl: $whatsappUrl);
    }

    private function updateGuestName(Conversation $conversation, Request $request, ?string $name): void
    {
        if ($request->user() === null && filled($name) && $conversation->guest_name !== trim($name)) {
            $conversation->update(['guest_name' => trim($name)]);
        }
    }

    private function currentConversation(Request $request): Conversation
    {
        $guestIdentifier = $request->session()->get('chat_guest_identifier');

        if (! is_string($guestIdentifier)) {
            $guestIdentifier = (string) Str::uuid();
            $request->session()->put('chat_guest_identifier', $guestIdentifier);
        }

        $conversationId = $request->session()->get('chat_conversation_id');
        $userId = $request->user()?->getAuthIdentifier();

        if (is_numeric($conversationId)) {
            $conversation = Conversation::query()
                ->whereKey((int) $conversationId)
                ->where(function ($query) use ($guestIdentifier, $userId): void {
                    if ($userId !== null) {
                        $query->where('user_id', $userId);
                    } else {
                        $query->whereNull('user_id')->where('guest_identifier', $guestIdentifier);
                    }
                })
                ->first();

            if ($conversation !== null) {
                return $conversation;
            }
        }

        $conversation = Conversation::query()->create([
            'user_id' => $userId,
            'guest_identifier' => $guestIdentifier,
            'status' => 'open',
        ]);
        $request->session()->put('chat_conversation_id', $conversation->id);

        return $conversation;
    }

    private function conversationResponse(
        Conversation $conversation,
        ?int $afterId = null,
        ?string $whatsappUrl = null,
    ): JsonResponse {
        if ($whatsappUrl === null && in_array($conversation->status, ['human_requested', 'in_progress'], true)) {
            $whatsappUrl = $this->whatsappHandoffUrl(
                $conversation,
                Setting::query()->value('whatsapp_business_number'),
            );
        }

        $conversation->messages()
            ->whereIn('sender_type', ['admin', 'ai'])
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $conversation->messages()
            ->when($afterId !== null, fn ($query) => $query->where('id', '>', $afterId))
            ->orderByDesc('id')
            ->limit(100)
            ->get(['id', 'message', 'sender_type', 'created_at'])
            ->reverse()
            ->values();

        return response()->json([
            'conversation_id' => $conversation->id,
            'status' => $conversation->status,
            'ai_enabled' => (bool) Setting::query()->value('ai_chat_enabled'),
            'whatsapp_url' => $whatsappUrl,
            'messages' => $messages->map(fn (ChatMessage $message): array => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_type' => $message->sender_type,
                'created_at' => $message->created_at?->toIso8601String(),
            ])
                ->all(),
            'last_message_id' => $messages->last()?->id,
        ]);
    }

    private function requestsHuman(string $message): bool
    {
        return preg_match('/\b(?:human|agent|talk to joy|joy|ain|talk to a person|real person|whatsapp)\b|manush\s+er\s+sathe\s+kotha\s+bolbo|মানুষের?\s+সাথে\s+কথা\s+বল(?:ব|বো)/iu', $message) === 1;
    }

    private function requestHandoff(Conversation $conversation): ?string
    {
        $shouldNotify = ! in_array($conversation->status, ['human_requested', 'in_progress'], true);

        if ($shouldNotify) {
            $conversation->update([
                'status' => 'human_requested',
                'handoff_requested_at' => now(),
            ]);
        }

        $settings = Setting::query()->first();
        $whatsappUrl = $this->whatsappHandoffUrl($conversation, $settings?->whatsapp_business_number);
        $recipient = $settings?->contact_email;

        if (! $shouldNotify || blank($recipient)) {
            return $whatsappUrl;
        }

        $transcript = $conversation->messages()
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->map(fn (ChatMessage $message): string => strtoupper($message->sender_type).': '.$message->message)
            ->implode("\n\n");

        try {
            Mail::to($recipient)->send(new ChatHandoffAlert($conversation, $transcript, $whatsappUrl));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Chat handoff email could not be delivered; the conversation remains in the admin inbox.', [
                'conversation_id' => $conversation->id,
                'exception' => $exception->getMessage(),
            ]);
        }

        return $whatsappUrl;
    }

    private function whatsappHandoffUrl(Conversation $conversation, ?string $businessNumber): ?string
    {
        if (blank($businessNumber) || preg_match('/^\+?[1-9]\d{7,14}$/', $businessNumber) !== 1) {
            return null;
        }

        $number = preg_replace('/\D+/', '', $businessNumber);
        $visitorName = $conversation->guest_name ?? $conversation->user?->name ?? 'Website visitor';
        $issue = $conversation->messages()->where('sender_type', 'user')->latest('id')->value('message')
            ?? 'Requested human support';
        $adminUrl = route('admin.chats.show', $conversation);
        $text = "Human support request from {$visitorName}.\nIssue: {$issue}\nAdmin chat: {$adminUrl}";

        return 'https://wa.me/'.$number.'?'.http_build_query(['text' => $text]);
    }
}
