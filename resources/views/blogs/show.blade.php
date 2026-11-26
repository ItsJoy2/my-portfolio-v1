@extends('layouts.public')

@section('title', $blog->localized('title').' | '.($settings?->localized('site_title') ?? 'My Portfolio'))

@section('content')
    <article class="mx-auto max-w-4xl px-5 py-14 sm:px-8 sm:py-20">
        <a href="{{ route('blogs.index') }}" class="text-sm font-medium text-cyan-200 hover:text-white">{{ __('← All articles') }}</a>
        <header class="mt-8">
            <p class="text-sm text-slate-500">{{ $blog->created_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</p>
            <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl">{{ $blog->localized('title') }}</h1>
            @if ($blog->thumbnail)
                <img src="{{ asset('storage/'.$blog->thumbnail) }}" alt="{{ $blog->localized('title') }}" class="mt-8 max-h-[34rem] w-full rounded-2xl object-cover">
            @endif
        </header>
        <div class="blog-content mt-10 text-slate-200">{!! $blog->localized('content') !!}</div>
    </article>
@endsection
