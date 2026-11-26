@extends('layouts.public')

@section('title', __('Blog').' | '.($settings?->localized('site_title') ?? 'My Portfolio'))

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-24">
        <p class="section-kicker">{{ __('Notes & ideas') }}</p>
        <h1 class="section-title">{{ __('The blog') }}</h1>
        <p class="mt-4 max-w-2xl leading-7 text-slate-400">{{ __('Writing about the things I build, learn, and find interesting.') }}</p>
        @if ($blogs->isNotEmpty())
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($blogs as $blog)
                    <article class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/70 transition hover:border-cyan-300/40">
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="block">
                            @if ($blog->thumbnail)
                                <img src="{{ asset('storage/'.$blog->thumbnail) }}" alt="" class="aspect-[16/10] w-full object-cover">
                            @else
                                <div class="aspect-[16/10] bg-gradient-to-br from-cyan-300/10 to-indigo-500/20"></div>
                            @endif
                            <div class="p-6">
                                <p class="text-sm text-slate-500">{{ $blog->created_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</p>
                                <h2 class="mt-3 text-xl font-semibold text-white">{{ $blog->localized('title') }}</h2>
                                <p class="mt-3 leading-7 text-slate-400">{{ \Illuminate\Support\Str::limit(strip_tags($blog->localized('content')), 150) }}</p>
                                <span class="mt-5 inline-block text-sm font-semibold text-cyan-200">{{ __('Read article →') }}</span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
            <div class="mt-10">{{ $blogs->links() }}</div>
        @else
            <p class="mt-10 rounded-2xl border border-white/10 bg-slate-900/70 p-8 text-slate-400">{{ __('There are no published articles yet.') }}</p>
        @endif
    </section>
@endsection
