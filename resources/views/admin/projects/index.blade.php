@extends('admin.layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Portfolio</p><h1 class="mt-2 text-3xl font-semibold text-white">Projects</h1></div>
        <a href="{{ route('admin.projects.create') }}" class="rounded-xl bg-cyan-300 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-200">Add project</a>
    </div>
    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-900">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <thead class="border-b border-white/10 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-4">Project</th><th class="px-5 py-4">Technologies</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($projects as $project)
                    <tr>
                        <td class="px-5 py-4"><p class="font-medium text-white">{{ $project->title }}</p><p class="mt-1 max-w-lg truncate text-slate-500">{{ $project->description }}</p></td>
                        <td class="px-5 py-4 text-slate-400">{{ implode(', ', $project->tech_stack ?? []) }}</td>
                        <td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.projects.edit', $project) }}" class="text-cyan-200 hover:text-white">Edit</a><form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200">Delete</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-10 text-center text-slate-400">No projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $projects->links() }}</div>
@endsection
