@extends('admin.layouts.app')

@section('title', $skill->exists ? 'Edit skill' : 'Add skill')

@section('content')
    <div class="mb-8"><a href="{{ route('admin.skills.index') }}" class="text-sm text-cyan-200 hover:text-white">← Skills</a><h1 class="mt-4 text-3xl font-semibold text-white">{{ $skill->exists ? 'Edit skill' : 'Add a skill' }}</h1></div>
    <form method="POST" action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" class="max-w-2xl space-y-6 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:p-8">
        @csrf
        @if ($skill->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="form-label">Name (English)<input class="form-input" name="name" value="{{ old('name', $skill->name) }}" required maxlength="100"></label>
            <label class="form-label">নাম (বাংলা)<input class="form-input" name="name_bn" value="{{ old('name_bn', $skill->name_bn) }}" maxlength="100"></label>
            <label class="form-label">Category (English)<input class="form-input" name="category" value="{{ old('category', $skill->category) }}" required maxlength="100" placeholder="Backend, Frontend, Tools…"></label>
            <label class="form-label">ক্যাটাগরি (বাংলা)<input class="form-input" name="category_bn" value="{{ old('category_bn', $skill->category_bn) }}" maxlength="100" placeholder="ব্যাকএন্ড, ফ্রন্টএন্ড"></label>
            <label class="form-label">Description (English)<textarea class="form-input min-h-28" name="description" rows="4">{{ old('description', $skill->description) }}</textarea></label>
            <label class="form-label">বিবরণ (বাংলা)<textarea class="form-input min-h-28" name="description_bn" rows="4">{{ old('description_bn', $skill->description_bn) }}</textarea></label>
        </div>
        <label class="form-label">Icon name <span class="font-normal text-slate-500">Optional text or icon key</span><input class="form-input" name="icon" value="{{ old('icon', $skill->icon) }}" maxlength="80"></label>
        <div class="flex gap-3"><button class="rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Save skill</button><a href="{{ route('admin.skills.index') }}" class="rounded-xl border border-white/10 px-5 py-3 text-slate-300 hover:bg-white/5">Cancel</a></div>
    </form>
@endsection
