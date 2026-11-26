@extends('admin.layouts.app')

@section('title', 'Blog posts')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Publishing</p><h1 class="mt-2 text-3xl font-semibold text-white">Blog posts</h1></div>
        <a href="{{ route('admin.blogs.create') }}" class="rounded-xl bg-cyan-300 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-200">Write a post</a>
    </div>
    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-900">
        <table class="w-full min-w-[44rem] text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Post</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Author</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($blogs as $blog)
                    <tr><td class="px-5 py-4"><p class="font-medium text-white">{{ $blog->title }}</p><p class="mt-1 text-slate-500">/blogs/{{ $blog->slug }}</p></td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $blog->status === 'published' ? 'bg-emerald-300/10 text-emerald-200' : 'bg-amber-300/10 text-amber-200' }}">{{ ucfirst($blog->status) }}</span></td><td class="px-5 py-4 text-slate-400">{{ $blog->author?->name ?? 'Unknown' }}</td><td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.blogs.edit', $blog) }}" class="text-cyan-200 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200">Delete</button></form></div></td></tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $blogs->links() }}</div>
@endsection
