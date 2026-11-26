@extends('admin.layouts.app')

@section('title', 'Messages')

@section('content')
    <div class="mb-8"><p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Inbox</p><h1 class="mt-2 text-3xl font-semibold text-white">Contact messages</h1></div>
    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-900">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">From</th><th class="px-5 py-4">Subject</th><th class="px-5 py-4">Received</th><th class="px-5 py-4 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($messages as $message)
                    <tr class="{{ $message->is_read ? '' : 'bg-cyan-300/[0.03]' }}"><td class="px-5 py-4"><a href="{{ route('admin.messages.show', $message) }}" class="font-medium text-white hover:text-cyan-200">{{ $message->name }}</a><p class="mt-1 text-slate-500">{{ $message->email }}</p></td><td class="px-5 py-4 text-slate-300">{{ $message->subject ?: 'No subject' }}</td><td class="px-5 py-4 text-slate-500">{{ $message->created_at->format('M j, Y') }}</td><td class="px-5 py-4 text-right"><a href="{{ route('admin.messages.show', $message) }}" class="text-cyan-200 hover:text-white">Read</a></td></tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">Your inbox is empty.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
