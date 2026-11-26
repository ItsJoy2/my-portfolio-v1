@props(['settings'])

@php
    $isHomePage = request()->routeIs('home');
    $homeUrl = route('home');
    $blogUrl = $isHomePage ? '#blog' : route('blogs.index');
@endphp

<div id="mobile-overlay" class="mobile-overlay md:hidden"></div>
<header id="site-header" class="site-header fixed inset-x-0 top-0 z-50 border-b border-white/5">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8" aria-label="{{ __('Main navigation') }}">
        <x-site-logo :settings="$settings" />

        <div class="flex items-center gap-4">
            <ul class="hidden items-center gap-8 text-sm font-medium text-slate-400 md:flex">
                <li><a href="{{ $homeUrl }}#home" class="nav-link transition-colors">{{ __('Home') }}</a></li>
                <li><a href="{{ $homeUrl }}#about" class="nav-link transition-colors">{{ __('About') }}</a></li>
                <li><a href="{{ $homeUrl }}#skills" class="nav-link transition-colors">{{ __('Skills') }}</a></li>
                <li><a href="{{ $homeUrl }}#projects" class="nav-link transition-colors">{{ __('Projects') }}</a></li>
                <li><a href="{{ $blogUrl }}" class="nav-link transition-colors">{{ __('Blog') }}</a></li>
                <li><a href="{{ $homeUrl }}#contact" class="nav-link transition-colors">{{ __('Contact') }}</a></li>
            </ul>

            <x-language-switcher />

            <button id="menu-toggle" type="button"
                class="menu-toggle rounded-lg p-2 text-slate-200 hover:bg-white/5 focus:outline-none focus:ring-2 focus:ring-brand-500 md:hidden"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="{{ __('Open navigation menu') }}"
                data-open-label="{{ __('Open navigation menu') }}" data-close-label="{{ __('Close navigation menu') }}">
                <svg class="icon-menu size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg class="icon-close size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </nav>
</header>

<nav id="mobile-menu" class="mobile-drawer md:hidden" aria-label="{{ __('Mobile navigation') }}">
    <ul class="flex flex-col gap-1 text-lg font-semibold text-slate-200">
        <li><a href="{{ $homeUrl }}#home" class="drawer-link block py-3 hover:text-brand-400">{{ __('Home') }}</a></li>
        <li><a href="{{ $homeUrl }}#about" class="drawer-link block py-3 hover:text-brand-400">{{ __('About') }}</a></li>
        <li><a href="{{ $homeUrl }}#skills" class="drawer-link block py-3 hover:text-brand-400">{{ __('Skills') }}</a></li>
        <li><a href="{{ $homeUrl }}#projects" class="drawer-link block py-3 hover:text-brand-400">{{ __('Projects') }}</a></li>
        <li><a href="{{ $blogUrl }}" class="drawer-link block py-3 hover:text-brand-400">{{ __('Blog') }}</a></li>
        <li><a href="{{ $homeUrl }}#contact" class="drawer-link block py-3 hover:text-brand-400">{{ __('Contact') }}</a></li>
        <li class="pt-3"><x-language-switcher /></li>
    </ul>
</nav>
