@extends('admin.layouts.app')

@section('title', 'Message from '.$message->name)

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-cyan-200 hover:text-white">← Inbox</a>
        <h1 class="mt-4 text-3xl font-semibold text-white">{{ $message->subject ?: 'Message from '.$message->name }}</h1>
        <span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $message->status === 'replied' ? 'bg-emerald-300/10 text-emerald-200' : 'bg-amber-300/10 text-amber-200' }}">{{ $message->status === 'replied' ? 'Replied' : 'Awaiting reply' }}</span>
    </div>
    <article class="max-w-3xl rounded-2xl border border-white/10 bg-slate-900 p-6 sm:p-8">
        <dl class="grid gap-5 border-b border-white/10 pb-6 sm:grid-cols-2">
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">From</dt><dd class="mt-1 font-medium text-white">{{ $message->name }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1"><a class="text-cyan-200 hover:text-white" href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Received</dt><dd class="mt-1 text-slate-300">{{ $message->created_at->format('F j, Y \a\t g:i A') }}</dd></div>
        </dl>
        <p class="mt-6 whitespace-pre-line leading-8 text-slate-200">{{ $message->message }}</p>
        @if ($message->reply)
            <section class="mt-8 rounded-xl border border-cyan-300/20 bg-cyan-300/5 p-5">
                <h2 class="font-semibold text-cyan-100">Previous reply</h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-200">{{ $message->reply }}</p>
                @if ($message->replied_at)
                    <p class="mt-3 text-xs text-slate-500">Sent {{ $message->replied_at->format('F j, Y \a\t g:i A') }}</p>
                @endif
            </section>
        @endif
        <form class="mt-8 space-y-4 border-t border-white/10 pt-6" method="POST" action="{{ route('admin.messages.reply', $message) }}">
            @csrf
            <label class="form-label">Reply to {{ $message->name }}
                <textarea class="form-input min-h-40" name="reply" rows="6" required maxlength="10000">{{ old('reply', $message->reply) }}</textarea>
            </label>
            <button type="submit" class="rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200">Send email reply</button>
        </form>
        <form class="mt-8 border-t border-white/10 pt-5" method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-xl border border-rose-300/20 px-4 py-2.5 text-sm font-semibold text-rose-200 hover:bg-rose-300/10">Delete message</button>
        </form>
    </article>
@endsection
