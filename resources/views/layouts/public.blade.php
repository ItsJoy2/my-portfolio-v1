<!doctype html>
<html lang="{{ app()->getLocale() }}" class="@yield('html-class')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $__env->yieldContent('description', $settings?->localized('meta_description') ?? 'A portfolio of projects, skills, and writing.') }}">
    <title>{{ $__env->yieldContent('title', $settings?->localized('site_title') ?? 'My Portfolio') }}</title>
    <x-site-favicon :settings="$settings" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class', 'min-h-screen bg-ink font-sans text-slate-300 antialiased selection:bg-brand-600 selection:text-white')">
    <x-custom-cursor />
    <x-site-header :settings="$settings" />
    <main class="@yield('main-class', 'pt-16')">
        @yield('content')
    </main>
    @hasSection('footer')
        @yield('footer')
    @else
        <footer class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p>&copy; {{ now()->year }} {{ $settings?->localized('site_title') ?? 'My Portfolio' }}. {{ __('All rights reserved.') }}</p>
                <a href="{{ route('admin.login') }}" class="hover:text-slate-200">Admin</a>
            </div>
        </footer>
    @endif
    @include('components.chat-widget')
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
