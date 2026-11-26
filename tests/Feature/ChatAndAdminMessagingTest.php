<?php

namespace Tests\Feature;

use App\Mail\AdminMessageReply;
use App\Mail\ChatHandoffAlert;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use App\Services\PortfolioAiClient;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ChatAndAdminMessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_the_public_chat_widget(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-portfolio-chat', false)
            ->assertSeeText('Message Joy')
            ->assertSee('name="csrf-token"', false);
    }

    public function test_guest_can_send_and_poll_messages_in_their_session_conversation(): void
    {
        $response = $this->postJson(route('chat.messages.store'), [
            'message' => 'Could you tell me about Laravel projects?',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'open')
            ->assertJsonPath('messages.0.sender_type', 'user');

        $conversation = Conversation::query()->firstOrFail();
        $this->assertNotNull($conversation->guest_identifier);
        $this->assertNull($conversation->user_id);
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conversation->id,
            'message' => 'Could you tell me about Laravel projects?',
            'sender_type' => 'user',
            'is_read' => false,
        ]);

        $this->getJson(route('chat.conversation'))
            ->assertOk()
            ->assertJsonPath('conversation_id', $conversation->id)
            ->assertJsonCount(1, 'messages');
    }

    public function test_guest_can_send_more_than_ten_messages_per_minute(): void
    {
        for ($messageNumber = 1; $messageNumber <= 11; $messageNumber++) {
            $this->postJson(route('chat.messages.store'), [
                'message' => "Message {$messageNumber}",
            ])->assertOk();
        }

        $this->assertDatabaseCount('chat_messages', 11);
    }

    public function test_human_keyword_creates_a_handoff_and_emails_a_whatsapp_link(): void
    {
        Mail::fake();
        Setting::factory()->create([
            'contact_email' => 'joy@example.test',
            'whatsapp_business_number' => '+8801712345678',
        ]);

        $response = $this->postJson(route('chat.messages.store'), [
            'name' => 'Ada Example',
            'message' => 'Manush er sathe kotha bolbo about my website.',
        ])->assertOk()->assertJsonPath('status', 'human_requested');

        $conversation = Conversation::query()->firstOrFail();
        $this->assertNotNull($conversation->handoff_requested_at);
        $this->assertSame('Ada Example', $conversation->guest_name);
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conversation->id,
            'message' => 'Manush er sathe kotha bolbo about my website.',
            'sender_type' => 'user',
        ]);

        $whatsappUrl = parse_url($response->json('whatsapp_url'));
        parse_str($whatsappUrl['query'], $whatsappMessage);
        $this->assertSame('wa.me', $whatsappUrl['host']);
        $this->assertSame('8801712345678', trim($whatsappUrl['path'], '/'));
        $this->assertStringContainsString('Ada Example', $whatsappMessage['text']);
        $this->assertStringContainsString(route('admin.chats.show', $conversation), $whatsappMessage['text']);

        Mail::assertSent(ChatHandoffAlert::class, fn (ChatHandoffAlert $mail): bool => $mail->hasTo('joy@example.test')
            && str_contains($mail->transcript, 'Manush er sathe kotha bolbo')
            && is_string($mail->whatsappUrl)
            && str_contains($mail->whatsappUrl, 'wa.me/8801712345678'));
    }

    public function test_ai_chat_uses_the_configured_openai_provider_and_saves_its_reply(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'I can help with Laravel and portfolio questions.']],
                ],
            ]),
        ]);
        Setting::factory()->create([
            'ai_chat_enabled' => true,
            'ai_provider' => 'openai',
            'openai_api_key' => 'test-openai-key',
        ]);

        $this->get(route('home'))->assertOk()->assertDontSee('test-openai-key');

        $this->postJson(route('chat.messages.store'), [
            'message' => 'What do you build?',
        ])->assertOk()
            ->assertJsonPath('messages.1.sender_type', 'ai')
            ->assertJsonPath('messages.1.message', 'I can help with Laravel and portfolio questions.');

        $this->assertDatabaseHas('chat_messages', [
            'message' => 'I can help with Laravel and portfolio questions.',
            'sender_type' => 'ai',
            'is_read' => true,
        ]);
        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.openai.com/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer test-openai-key')
            && str_contains($request['messages'][0]['content'], 'MCP-compatible structured portfolio context')
            && str_contains($request['messages'][0]['content'], 'Banglish')
            && str_contains($request['messages'][0]['content'], 'Mindchainwallet.com'));
    }

    public function test_ai_chat_uses_the_configured_gemini_provider(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'I can share details about the portfolio.']]]],
                ],
            ]),
        ]);
        Setting::factory()->create([
            'ai_chat_enabled' => true,
            'ai_provider' => 'gemini',
            'gemini_api_key' => 'test-gemini-key',
        ]);

        $this->postJson(route('chat.messages.store'), ['message' => 'Tell me about your services.'])
            ->assertOk()
            ->assertJsonPath('messages.1.message', 'I can share details about the portfolio.');

        Http::assertSent(fn (ClientRequest $request): bool => str_contains($request->url(), 'generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent')
            && $request->hasHeader('x-goog-api-key', 'test-gemini-key'));
    }

    public function test_ai_provider_failure_returns_a_friendly_saved_reply_without_dropping_the_visitor_message(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response(['error' => 'upstream unavailable'], 503),
        ]);
        Setting::factory()->create([
            'ai_chat_enabled' => true,
            'ai_provider' => 'openai',
            'openai_api_key' => 'test-openai-key',
        ]);

        $this->postJson(route('chat.messages.store'), ['message' => 'Need some portfolio help.'])
            ->assertOk()
            ->assertJsonPath('messages.1.sender_type', 'ai')
            ->assertJsonPath('messages.1.message', 'The AI assistant is temporarily unavailable. Your message is saved; please try again or request human support.');

        $this->assertDatabaseHas('chat_messages', [
            'message' => 'Need some portfolio help.',
            'sender_type' => 'user',
        ]);
        $this->assertDatabaseHas('chat_messages', [
            'message' => 'The AI assistant is temporarily unavailable. Your message is saved; please try again or request human support.',
            'sender_type' => 'ai',
            'is_read' => true,
        ]);
    }

    public function test_ai_connection_failure_returns_a_friendly_saved_chat_reply_instead_of_crashing(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::failedConnection(),
        ]);
        Setting::factory()->create([
            'ai_chat_enabled' => true,
            'ai_provider' => 'openai',
            'openai_api_key' => 'test-openai-key',
        ]);

        $this->postJson(route('chat.messages.store'), ['message' => 'Can you help me?'])
            ->assertOk()
            ->assertJsonPath('messages.1.sender_type', 'ai')
            ->assertJsonPath('messages.1.message', 'The AI assistant is temporarily unavailable. Your message is saved; please try again or request human support.');

        $this->assertDatabaseHas('chat_messages', [
            'message' => 'Can you help me?',
            'sender_type' => 'user',
        ]);
        $this->assertDatabaseHas('chat_messages', [
            'message' => 'The AI assistant is temporarily unavailable. Your message is saved; please try again or request human support.',
            'sender_type' => 'ai',
            'is_read' => true,
        ]);
    }

    public function test_ai_chat_uses_the_configured_environment_key_when_no_database_key_exists(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'Environment-configured reply.']]],
            ]),
        ]);
        config(['services.openai.api_key' => 'environment-openai-key']);
        Setting::factory()->create([
            'ai_chat_enabled' => true,
            'ai_provider' => 'openai',
        ]);

        $this->postJson(route('chat.messages.store'), ['message' => 'Can you help?'])
            ->assertOk()
            ->assertJsonPath('messages.1.message', 'Environment-configured reply.');

        Http::assertSent(fn (ClientRequest $request): bool => $request->hasHeader('Authorization', 'Bearer environment-openai-key'));
    }

    public function test_ai_reuses_a_cached_reply_for_an_identical_request(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'Cached portfolio answer.']]],
            ]),
        ]);
        $settings = Setting::factory()->create([
            'ai_provider' => 'openai',
            'openai_api_key' => 'test-openai-key',
        ]);
        $messages = new EloquentCollection([
            new ChatMessage(['message' => 'What projects are featured?', 'sender_type' => 'user']),
        ]);
        $aiClient = app(PortfolioAiClient::class);

        $firstReply = $aiClient->reply($settings, 'Portfolio system prompt.', $messages);
        $secondReply = $aiClient->reply($settings, 'Portfolio system prompt.', $messages);

        $this->assertSame('Cached portfolio answer.', $firstReply);
        $this->assertSame($firstReply, $secondReply);
        Http::assertSentCount(1);
    }

    public function test_admin_reply_is_saved_and_sent_to_the_contact_email(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['is_admin' => true]);
        $message = Message::factory()->create([
            'name' => 'Ada Example',
            'email' => 'ada@example.test',
            'subject' => 'Project enquiry',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $message), [
                'reply' => 'Thanks, I would be happy to discuss your project.',
            ])
            ->assertRedirect(route('admin.messages.show', $message))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'reply' => 'Thanks, I would be happy to discuss your project.',
            'status' => 'replied',
        ]);
        $this->assertNotNull($message->fresh()->replied_at);

        Mail::assertSent(AdminMessageReply::class, fn (AdminMessageReply $mail): bool => $mail->hasTo('ada@example.test')
            && $mail->message->reply === 'Thanks, I would be happy to discuss your project.');
    }

    public function test_reply_email_escapes_visitor_supplied_content(): void
    {
        $message = Message::factory()->make([
            'name' => '<script>alert(1)</script>',
            'message' => '<img src=x onerror=alert(1)>',
            'reply' => '<script>alert(2)</script>',
        ]);

        $html = view('emails.admin-message-reply', compact('message'))->render();

        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('&lt;img', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('<img', $html);
    }

    public function test_admin_can_save_encrypted_ai_credentials_and_enable_a_provider(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'site_title' => 'Test Portfolio',
                'ai_chat_enabled' => '1',
                'ai_provider' => 'openai',
                'openai_api_key' => 'sk-private-test-key',
                'whatsapp_business_number' => '+8801712345678',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        $settings = Setting::query()->firstOrFail();
        $this->assertTrue($settings->ai_chat_enabled);
        $this->assertSame('openai', $settings->ai_provider);
        $this->assertSame('+8801712345678', $settings->whatsapp_business_number);
        $this->assertSame('sk-private-test-key', $settings->openai_api_key);
        $this->assertArrayNotHasKey('openai_api_key', $settings->toArray());
        $this->assertDatabaseMissing('settings', ['openai_api_key' => 'sk-private-test-key']);
        $this->assertNotSame('sk-private-test-key', DB::table('settings')->value('openai_api_key'));
    }

    public function test_admin_cannot_enable_ai_without_the_selected_provider_key(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'site_title' => 'Test Portfolio',
                'ai_chat_enabled' => '1',
                'ai_provider' => 'gemini',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('gemini_api_key');

        $this->assertDatabaseMissing('settings', ['ai_chat_enabled' => true]);
    }

    public function test_admin_routes_protect_the_cache_and_chat_inboxes(): void
    {
        $member = User::factory()->create(['is_admin' => false]);

        $this->actingAs($member)
            ->post(route('admin.cache.clear'))
            ->assertForbidden();

        $this->get(route('admin.chats.index'))->assertForbidden();
    }

    public function test_admin_can_reply_to_a_pending_chat_and_resolve_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $conversation = Conversation::query()->create([
            'guest_identifier' => fake()->uuid(),
            'status' => 'human_requested',
        ]);
        $visitorMessage = $conversation->messages()->create([
            'message' => 'I need a person to help.',
            'sender_type' => 'user',
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.chats.reply', $conversation), ['message' => 'I can help you with that.'])
            ->assertRedirect(route('admin.chats.show', $conversation));

        $this->assertSame('in_progress', $conversation->fresh()->status);
        $this->assertTrue($visitorMessage->fresh()->is_read);
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conversation->id,
            'message' => 'I can help you with that.',
            'sender_type' => 'admin',
        ]);

        $this->post(route('admin.chats.resolve', $conversation))
            ->assertRedirect(route('admin.chats.show', $conversation));

        $this->assertSame('resolved', $conversation->fresh()->status);
    }

    public function test_admin_can_switch_chat_modes_and_use_the_messenger_inbox(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $conversation = Conversation::query()->create([
            'guest_identifier' => fake()->uuid(),
            'guest_name' => 'Ada Example',
            'status' => 'open',
        ]);
        $visitorMessage = $conversation->messages()->create([
            'message' => 'I need help with a website.',
            'sender_type' => 'user',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.chats.index', ['conversation' => $conversation->id]))
            ->assertOk()
            ->assertSeeText('Messenger inbox')
            ->assertSeeText('Ada Example');

        $this->postJson(route('admin.chats.mode', $conversation), ['mode' => 'human'])
            ->assertOk()
            ->assertJsonPath('status', 'in_progress');

        $reply = $this->postJson(route('admin.chats.reply', $conversation), [
            'message' => 'I can help with that.',
        ])->assertOk()
            ->assertJsonPath('status', 'in_progress')
            ->assertJsonPath('message.sender_type', 'admin');

        $this->assertTrue($visitorMessage->fresh()->is_read);

        $this->getJson(route('admin.chats.messages', $conversation).'?after_id='.$reply->json('message.id'))
            ->assertOk()
            ->assertJsonPath('status', 'in_progress');

        $this->postJson(route('admin.chats.mode', $conversation), ['mode' => 'ai_active'])
            ->assertOk()
            ->assertJsonPath('status', 'open');

        $this->assertSame('open', $conversation->fresh()->status);
    }

    public function test_admin_content_updates_invalidate_cached_public_projects(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Project::factory()->create(['title' => 'Cached project']);

        $this->get(route('home'))->assertSeeText('Cached project');

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'title' => 'Fresh project',
                'description' => 'An updated portfolio project.',
                'tech_stack' => 'Laravel',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->get(route('home'))->assertSeeText('Fresh project');
    }

    public function test_admin_can_clear_application_and_compiled_caches(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.cache.clear'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status', 'Application, route, view, and configuration caches cleared.');
    }
}
