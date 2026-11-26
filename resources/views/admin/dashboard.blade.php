@extends('admin.layouts.app')

@section('title', 'Overview')

@section('content')
    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Overview</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-white">Dashboard</h1>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Projects', $projectCount, route('admin.projects.index')],
            ['Skills', $skillCount, route('admin.skills.index')],
            ['Blog posts', $blogCount, route('admin.blogs.index')],
            ['Unread messages', $unreadMessageCount, route('admin.messages.index')],
            ['Pending human support', $pendingHandoffCount, route('admin.chats.index')],
        ] as [$label, $count, $url])
            <a href="{{ $url }}" class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:border-cyan-300/40">
                <p class="text-sm text-slate-400">{{ $label }}</p>
                <p class="mt-3 text-4xl font-semibold text-white">{{ $count }}</p>
            </a>
        @endforeach
    </div>
    <section class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-slate-900">
        <div class="flex items-center justify-between border-b border-white/10 px-6 py-4">
            <h2 class="font-semibold text-white">Recent messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-cyan-200 hover:text-white">View all</a>
        </div>
        @forelse ($recentMessages as $message)
            <a href="{{ route('admin.messages.show', $message) }}" class="flex flex-col gap-1 border-b border-white/5 px-6 py-4 last:border-0 hover:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between">
                <span class="font-medium text-white">{{ $message->name }} <span class="font-normal text-slate-500">· {{ $message->subject ?: 'No subject' }}</span></span>
                <span class="text-sm text-slate-500">{{ $message->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="px-6 py-8 text-sm text-slate-400">No messages have been received yet.</p>
        @endforelse
    </section>
    <section class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-slate-900">
        <div class="flex items-center justify-between border-b border-white/10 px-6 py-4">
            <h2 class="font-semibold text-white">Recent visitor chats</h2>
            <a href="{{ route('admin.chats.index') }}" class="text-sm text-cyan-200 hover:text-white">Open inbox</a>
        </div>
        @forelse ($recentConversations as $conversation)
            <a href="{{ route('admin.chats.show', $conversation) }}" class="flex flex-col gap-1 border-b border-white/5 px-6 py-4 last:border-0 hover:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between">
                <span class="font-medium text-white">Chat #{{ $conversation->id }} <span class="font-normal text-slate-500">· {{ \Illuminate\Support\Str::limit($conversation->latestMessage?->message ?? 'No messages yet', 80) }}</span></span>
                <span class="text-sm {{ $conversation->status === 'human_requested' ? 'text-amber-200' : 'text-slate-500' }}">{{ str_replace('_', ' ', ucfirst($conversation->status)) }} · {{ $conversation->updated_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="px-6 py-8 text-sm text-slate-400">No visitor chats have been received yet.</p>
        @endforelse
    </section>
@endsection
