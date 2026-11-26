<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use JsonException;
use LogicException;
use RuntimeException;

class PortfolioAiClient
{
    /**
     * @throws JsonException
     */
    public function reply(Setting $settings, string $systemPrompt, Collection $messages): string
    {
        $apiKey = $settings->ai_provider === 'gemini'
            ? ($settings->gemini_api_key ?: config('services.gemini.api_key'))
            : ($settings->openai_api_key ?: config('services.openai.api_key'));

        if (! is_string($apiKey) || blank($apiKey)) {
            throw new LogicException('The selected AI provider does not have an API key configured.');
        }

        $transcript = $messages->map(fn (ChatMessage $message): array => [
            'role' => $message->sender_type === 'user' ? 'user' : 'assistant',
            'content' => $message->message,
        ])->all();
        $cacheKey = 'portfolio-ai:reply:v1:'.hash('sha256', json_encode([
            'provider' => $settings->ai_provider,
            'system_prompt' => $systemPrompt,
            'transcript' => $transcript,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return Cache::remember($cacheKey, now()->addSeconds(90), fn (): string => match ($settings->ai_provider) {
            'openai' => $this->openAiReply($apiKey, $systemPrompt, $messages),
            'gemini' => $this->geminiReply($apiKey, $systemPrompt, $messages),
            default => throw new LogicException('The configured AI provider is not supported.'),
        });
    }

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    private function openAiReply(string $apiKey, string $systemPrompt, Collection $messages): string
    {
        $conversation = $messages->map(fn (ChatMessage $message): array => [
            'role' => $message->sender_type === 'user' ? 'user' : 'assistant',
            'content' => $message->message,
        ])->all();

        $response = Http::acceptJson()
            ->withToken($apiKey)
            ->connectTimeout(3)
            ->timeout(20)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ...$conversation,
                ],
                'temperature' => 0.4,
            ])
            ->throw();

        $reply = $response->json('choices.0.message.content');

        if (! is_string($reply) || trim($reply) === '') {
            throw new RuntimeException('The OpenAI response did not contain a text reply.');
        }

        return trim($reply);
    }

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    private function geminiReply(string $apiKey, string $systemPrompt, Collection $messages): string
    {
        $contents = $messages->map(fn (ChatMessage $message): array => [
            'role' => $message->sender_type === 'user' ? 'user' : 'model',
            'parts' => [['text' => $message->message]],
        ])->all();

        $response = Http::acceptJson()
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->connectTimeout(3)
            ->timeout(20)
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent', [
                'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents' => $contents,
                'generationConfig' => ['temperature' => 0.4],
            ])
            ->throw();

        $reply = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($reply) || trim($reply) === '') {
            throw new RuntimeException('The Gemini response did not contain a text reply.');
        }

        return trim($reply);
    }
}
