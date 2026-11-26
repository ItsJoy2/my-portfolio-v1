@extends('admin.layouts.app')

@section('title', 'Chat #'.$conversation->id)

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('admin.chats.index') }}" class="text-sm text-cyan-200 hover:text-white">← Live chats</a>
            <h1 class="mt-3 text-3xl font-semibold text-white">Conversation #{{ $conversation->id }}</h1>
            <p class="mt-2 text-sm text-slate-400">
                {{ $conversation->user?->email ?? 'Guest visitor' }}
                <span class="mx-2">·</span>
                <span data-conversation-status>{{ str_replace('_', ' ', ucfirst($conversation->status)) }}</span>
            </p>
        </div>
        @if ($conversation->status !== 'resolved')
            <form method="POST" action="{{ route('admin.chats.resolve', $conversation) }}">
                @csrf
                <button type="submit" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Mark resolved</button>
            </form>
        @endif
    </div>
    <section class="max-w-3xl rounded-2xl border border-white/10 bg-slate-900 p-5 sm:p-7"
        data-admin-chat
        data-poll-url="{{ route('admin.chats.messages', $conversation) }}">
        <div class="max-h-[55vh] min-h-64 space-y-4 overflow-y-auto" data-chat-messages aria-live="polite">
            @foreach ($conversation->messages as $chatMessage)
                <article class="max-w-[90%] rounded-2xl px-4 py-3 {{ $chatMessage->sender_type === 'user' ? 'bg-white/10 text-slate-100' : ($chatMessage->sender_type === 'admin' ? 'ml-auto bg-cyan-300/10 text-cyan-50' : 'ml-auto bg-violet-300/10 text-violet-50') }}" data-message-id="{{ $chatMessage->id }}">
                    <p class="mb-1 text-xs font-semibold uppercase tracking-wide opacity-60">{{ $chatMessage->sender_type === 'ai' ? 'AI assistant' : ucfirst($chatMessage->sender_type) }}</p>
                    <p class="whitespace-pre-wrap break-words">{{ $chatMessage->message }}</p>
                    <time class="mt-2 block text-right text-[11px] opacity-50">{{ $chatMessage->created_at->format('M j, g:i A') }}</time>
                </article>
            @endforeach
        </div>
        @if ($conversation->status !== 'resolved')
            <form class="mt-6 space-y-3 border-t border-white/10 pt-5" method="POST" action="{{ route('admin.chats.reply', $conversation) }}">
                @csrf
                <label class="form-label">Your reply
                    <textarea class="form-input min-h-24" name="message" rows="3" maxlength="10000" required>{{ old('message') }}</textarea>
                </label>
                <button type="submit" class="rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200">Send reply</button>
            </form>
        @endif
    </section>
@endsection
