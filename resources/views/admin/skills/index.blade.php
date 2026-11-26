@extends('admin.layouts.app')

@section('title', 'Skills')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Portfolio</p><h1 class="mt-2 text-3xl font-semibold text-white">Skills</h1></div>
        <a href="{{ route('admin.skills.create') }}" class="rounded-xl bg-cyan-300 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-200">Add skill</a>
    </div>
    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-900">
        <table class="w-full min-w-[36rem] text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Skill</th><th class="px-5 py-4">Category</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($skills as $skill)
                    <tr><td class="px-5 py-4"><p class="font-medium text-white">{{ $skill->name }}</p><p class="mt-1 text-slate-500">{{ $skill->description }}</p></td><td class="px-5 py-4 text-slate-400">{{ $skill->category }}</td><td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.skills.edit', $skill) }}" class="text-cyan-200 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Delete this skill?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200">Delete</button></form></div></td></tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-10 text-center text-slate-400">No skills yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $skills->links() }}</div>
@endsection
