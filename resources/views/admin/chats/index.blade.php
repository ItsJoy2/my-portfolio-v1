@extends('admin.layouts.app')

@section('title', 'Live chats')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Visitor support</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">Messenger inbox</h1>
        </div>
        <p class="text-sm text-slate-400">Inbox and conversation update automatically.</p>
    </div>

    <section
        class="grid min-h-[72vh] overflow-hidden rounded-2xl border border-white/10 bg-slate-900 lg:grid-cols-[20rem_minmax(0,1fr)]"
        data-messenger-chat
        data-inbox-url="{{ route('admin.chats.updates') }}"
        @if ($selectedConversation)
            data-poll-url="{{ route('admin.chats.messages', $selectedConversation) }}"
            data-reply-url="{{ route('admin.chats.reply', $selectedConversation) }}"
            data-mode-url="{{ route('admin.chats.mode', $selectedConversation) }}"
            data-resolve-url="{{ route('admin.chats.resolve', $selectedConversation) }}"
            data-conversation-id="{{ $selectedConversation->id }}"
        @endif
    >
        <aside class="flex max-h-72 flex-col border-b border-white/10 lg:max-h-none lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-white">Conversations</h2>
                    <p class="mt-1 text-xs text-slate-500">Latest 50 chats</p>
                </div>
                <span class="rounded-full bg-white/5 px-2.5 py-1 text-xs text-slate-400" data-inbox-count>{{ $conversations->count() }}</span>
            </div>
            <nav class="min-h-0 flex-1 divide-y divide-white/5 overflow-y-auto" data-inbox-list aria-label="Chat conversations">
                @forelse ($conversations as $conversation)
                    @php
                        $visitorName = $conversation->guest_name ?? $conversation->user?->name ?? 'Guest visitor';
                    @endphp
                    <a
                        href="{{ route('admin.chats.index', ['conversation' => $conversation->id]) }}"
                        class="block border-l-2 px-4 py-4 transition hover:bg-white/[0.04] {{ $selectedConversation?->id === $conversation->id ? 'border-cyan-300 bg-white/[0.05]' : 'border-transparent' }}"
                        data-inbox-conversation="{{ $conversation->id }}"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <span class="truncate text-sm font-semibold text-white" data-thread-name>{{ $visitorName }}</span>
                            <time class="shrink-0 text-[11px] text-slate-500" data-thread-time datetime="{{ $conversation->updated_at?->toIso8601String() }}">{{ $conversation->updated_at?->diffForHumans() }}</time>
                        </div>
                        <p class="mt-1 truncate text-xs text-slate-500">{{ $conversation->user?->email ?? 'Website visitor' }}</p>
                        <div class="mt-2 flex items-center justify-between gap-3">
                            <p class="truncate text-sm text-slate-400" data-thread-message>{{ \Illuminate\Support\Str::limit($conversation->latestMessage?->message ?? 'No messages yet', 72) }}</p>
                            <span class="{{ $conversation->unread_user_messages_count > 0 ? '' : 'hidden' }} shrink-0 rounded-full bg-cyan-300 px-2 py-0.5 text-[10px] font-bold text-slate-950" data-thread-unread>{{ $conversation->unread_user_messages_count }}</span>
                        </div>
                        <span class="mt-2 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $conversation->status === 'human_requested' ? 'bg-amber-300/10 text-amber-200' : ($conversation->status === 'in_progress' ? 'bg-cyan-300/10 text-cyan-100' : 'bg-white/5 text-slate-400') }}" data-thread-status>
                            {{ str_replace('_', ' ', ucfirst($conversation->status)) }}
                        </span>
                    </a>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500" data-inbox-empty>No visitor chats yet.</p>
                @endforelse
            </nav>
        </aside>

        @if ($selectedConversation)
            @php
                $selectedVisitorName = $selectedConversation->guest_name ?? $selectedConversation->user?->name ?? 'Guest visitor';
            @endphp
            <div class="flex min-h-[32rem] min-w-0 flex-col" data-chat-pane>
                <header class="flex flex-col gap-3 border-b border-white/10 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-white" data-selected-name>{{ $selectedVisitorName }}</h2>
                        <p class="mt-1 truncate text-xs text-slate-500">{{ $selectedConversation->user?->email ?? 'Guest visitor' }} <span class="px-1">·</span> Chat #{{ $selectedConversation->id }}</p>
                        <p class="mt-1 text-xs font-medium text-cyan-100" data-conversation-status>{{ str_replace('_', ' ', ucfirst($selectedConversation->status)) }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="button" class="rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-white/5" data-chat-mode-toggle>
                            {{ $selectedConversation->status === 'in_progress' ? 'Switch to AI' : 'Human mode' }}
                        </button>
                        <button type="button" class="rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-white/5 {{ $selectedConversation->status === 'resolved' ? 'hidden' : '' }}" data-chat-resolve>
                            Resolve
                        </button>
                    </div>
                </header>

                <div class="flex-1 space-y-3 overflow-y-auto p-4 sm:p-6" data-chat-messages aria-live="polite">
                    @foreach ($selectedConversation->messages as $chatMessage)
                        <article class="max-w-[88%] rounded-2xl px-4 py-3 {{ $chatMessage->sender_type === 'user' ? 'bg-white/10 text-slate-100' : ($chatMessage->sender_type === 'admin' ? 'ml-auto bg-cyan-300/10 text-cyan-50' : 'ml-auto bg-violet-300/10 text-violet-50') }}" data-message-id="{{ $chatMessage->id }}">
                            <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide opacity-60">{{ $chatMessage->sender_type === 'ai' ? 'AI assistant' : ucfirst($chatMessage->sender_type) }}</p>
                            <p class="whitespace-pre-wrap break-words text-sm leading-6">{{ $chatMessage->message }}</p>
                            <time class="mt-2 block text-right text-[10px] opacity-50" datetime="{{ $chatMessage->created_at?->toIso8601String() }}">{{ $chatMessage->created_at?->format('M j, g:i A') }}</time>
                        </article>
                    @endforeach
                </div>
                <p class="px-5 text-xs text-rose-200" data-chat-error role="alert"></p>
                <form class="flex items-end gap-3 border-t border-white/10 p-4 sm:p-5 {{ $selectedConversation->status === 'resolved' ? 'hidden' : '' }}" data-chat-reply-form>
                    @csrf
                    <label class="sr-only" for="admin-chat-reply">Write a reply</label>
                    <textarea id="admin-chat-reply" class="max-h-32 min-h-12 flex-1 resize-y rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white outline-none placeholder:text-slate-500 focus:border-cyan-300" name="message" rows="1" maxlength="10000" placeholder="Write a reply..." required></textarea>
                    <button class="rounded-xl bg-cyan-300 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Send</button>
                </form>
            </div>
        @else
            <div class="flex items-center justify-center p-8 text-center">
                <div>
                    <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-white/5 text-2xl text-slate-500">✦</div>
                    <h2 class="mt-4 font-semibold text-white">Your inbox is ready</h2>
                    <p class="mt-2 max-w-xs text-sm leading-6 text-slate-400">New visitor messages will appear here. Select a conversation to reply.</p>
                </div>
            </div>
        @endif
    </section>
@endsection
