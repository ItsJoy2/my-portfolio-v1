@extends('admin.layouts.app')

@section('title', $project->exists ? 'Edit project' : 'Add project')

@section('content')
    <div class="mb-8"><a href="{{ route('admin.projects.index') }}" class="text-sm text-cyan-200 hover:text-white">← Projects</a><h1 class="mt-4 text-3xl font-semibold text-white">{{ $project->exists ? 'Edit project' : 'Add a project' }}</h1></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="max-w-3xl space-y-6 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:p-8">
        @csrf
        @if ($project->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="form-label">Title (English)<input class="form-input" name="title" value="{{ old('title', $project->title) }}" required maxlength="180"></label>
            <label class="form-label">শিরোনাম (বাংলা)<input class="form-input" name="title_bn" value="{{ old('title_bn', $project->title_bn) }}" maxlength="180"></label>
            <label class="form-label">Description (English)<textarea class="form-input min-h-36" name="description" rows="6" required>{{ old('description', $project->description) }}</textarea></label>
            <label class="form-label">বিবরণ (বাংলা)<textarea class="form-input min-h-36" name="description_bn" rows="6">{{ old('description_bn', $project->description_bn) }}</textarea></label>
        </div>
        <label class="form-label">Technologies <span class="font-normal text-slate-500">Comma-separated</span><input class="form-input" name="tech_stack" value="{{ old('tech_stack', implode(', ', $project->tech_stack ?? [])) }}" placeholder="Laravel, PHP, Tailwind CSS"></label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="form-label">GitHub URL<input class="form-input" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}"></label>
            <label class="form-label">Live URL<input class="form-input" type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}"></label>
        </div>
        @if ($project->thumbnail)<img src="{{ asset('storage/'.$project->thumbnail) }}" alt="" class="h-32 rounded-xl object-cover">@endif
        <label class="form-label">Thumbnail <span class="font-normal text-slate-500">JPG, PNG, or WebP; up to 5 MB</span><input class="block w-full text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-white/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"></label>
        <div class="flex gap-3"><button class="rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Save project</button><a href="{{ route('admin.projects.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-slate-300 hover:bg-white/5">Cancel</a></div>
    </form>
@endsection
