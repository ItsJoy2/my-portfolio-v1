<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = Conversation::query()
            ->with(['latestMessage', 'user'])
            ->withCount([
                'messages as unread_user_messages_count' => fn ($query) => $query
                    ->where('sender_type', 'user')
                    ->where('is_read', false),
            ])
            ->latest('updated_at')
            ->limit(50)
            ->get();
        $selectedConversationId = $request->integer('conversation') ?: $conversations->first()?->id;
        $selectedConversation = $selectedConversationId
            ? Conversation::query()->with('user')->find($selectedConversationId)
            : null;

        if ($selectedConversation !== null) {
            $selectedConversation->messages()
                ->where('sender_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);
            $selectedConversation->setRelation('messages', $selectedConversation->messages()
                ->latest('id')
                ->limit(100)
                ->get()
                ->reverse()
                ->values());

            $conversations->firstWhere('id', $selectedConversation->id)
                ?->setAttribute('unread_user_messages_count', 0);
        }

        return view('admin.chats.index', [
            'conversations' => $conversations,
            'selectedConversation' => $selectedConversation,
        ]);
    }

    public function updates(): JsonResponse
    {
        return response()->json([
            'conversations' => Conversation::query()
                ->with(['latestMessage', 'user'])
                ->withCount([
                    'messages as unread_user_messages_count' => fn ($query) => $query
                        ->where('sender_type', 'user')
                        ->where('is_read', false),
                ])
                ->latest('updated_at')
                ->limit(50)
                ->get()
                ->map(fn (Conversation $conversation): array => [
                    'id' => $conversation->id,
                    'name' => $conversation->guest_name ?? $conversation->user?->name ?? 'Guest visitor',
                    'email' => $conversation->user?->email,
                    'status' => $conversation->status,
                    'last_message' => $conversation->latestMessage?->message ?? 'No messages yet',
                    'updated_at' => $conversation->updated_at?->toIso8601String(),
                    'unread_count' => $conversation->unread_user_messages_count,
                ]),
        ]);
    }

    public function show(Conversation $conversation): View
    {
        $conversation->messages()
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('admin.chats.show', [
            'conversation' => $conversation->load('messages'),
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $validated = $request->validate([
            'after_id' => ['nullable', 'integer', 'min:0'],
        ]);
        $afterId = (int) ($validated['after_id'] ?? 0);

        $conversation->messages()
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'status' => $conversation->status,
            'messages' => $conversation->messages()
                ->where('id', '>', $afterId)
                ->orderBy('id')
                ->limit(100)
                ->get(['id', 'message', 'sender_type', 'created_at'])
                ->map(fn ($message): array => [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_type' => $message->sender_type,
                    'created_at' => $message->created_at?->toIso8601String(),
                ])
                ->all(),
        ]);
    }

    public function reply(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $conversation->messages()
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $conversation->messages()->create([
            'message' => $validated['message'],
            'sender_type' => 'admin',
            'is_read' => true,
        ]);

        if ($conversation->status !== 'resolved') {
            $conversation->update(['status' => 'in_progress']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $conversation->fresh()->status,
                'message' => $conversation->messages()->latest('id')->first(['id', 'message', 'sender_type', 'created_at']),
            ]);
        }

        return to_route('admin.chats.show', $conversation)->with('status', 'Reply sent.');
    }

    public function setMode(Request $request, Conversation $conversation): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:ai_active,human'],
        ]);
        $status = $validated['mode'] === 'human' ? 'in_progress' : 'open';
        $conversation->update(['status' => $status]);

        if ($status === 'in_progress') {
            $conversation->messages()
                ->where('sender_type', 'user')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json([
            'status' => $status,
            'mode' => $validated['mode'],
        ]);
    }

    public function resolve(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $conversation->update(['status' => 'resolved']);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'resolved']);
        }

        return to_route('admin.chats.show', $conversation)->with('status', 'Conversation marked as resolved.');
    }
}
