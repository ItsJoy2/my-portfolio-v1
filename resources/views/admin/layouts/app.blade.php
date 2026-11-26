<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-site-favicon :settings="$brandSettings" />
    <title>@yield('title', 'Admin') · {{ config('app.name', 'Portfolio') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-white/10 bg-slate-900 transition-transform md:translate-x-0">
        <div class="flex items-center justify-between border-b border-white/10 px-6 py-5">
            <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white">Portfolio admin</a>
            <button type="button" class="rounded-lg p-2 text-slate-400 hover:bg-white/5 md:hidden" data-admin-sidebar-toggle aria-expanded="false" aria-controls="admin-sidebar" aria-label="Close admin menu">✕</button>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-active' : '' }}">Overview</a>
            <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->routeIs('admin.projects.*') ? 'admin-nav-active' : '' }}">Projects</a>
            <a href="{{ route('admin.skills.index') }}" class="admin-nav-link {{ request()->routeIs('admin.skills.*') ? 'admin-nav-active' : '' }}">Skills</a>
            <a href="{{ route('admin.blogs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.blogs.*') ? 'admin-nav-active' : '' }}">Blog posts</a>
            <a href="{{ route('admin.messages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'admin-nav-active' : '' }}">Messages</a>
            <a href="{{ route('admin.chats.index') }}" class="admin-nav-link {{ request()->routeIs('admin.chats.*') ? 'admin-nav-active' : '' }}">Live chats</a>
            <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'admin-nav-active' : '' }}">Site settings</a>
        </nav>
        <div class="border-t border-white/10 p-4">
            <form method="POST" action="{{ route('admin.cache.clear') }}" class="mb-2">
                @csrf
                <button class="admin-nav-link w-full text-left" type="submit">Clear cache</button>
            </form>
            <p class="truncate px-3 pb-3 text-xs text-slate-500">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="admin-nav-link w-full text-left text-rose-200 hover:bg-rose-400/10">Sign out</button>
            </form>
        </div>
    </aside>
    <div class="min-h-screen md:ml-64">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-white/10 bg-slate-950/90 px-5 py-4 backdrop-blur sm:px-8">
            <div class="flex items-center gap-4">
                <button type="button" class="rounded-lg border border-white/10 p-2 text-slate-300 md:hidden" data-admin-sidebar-toggle aria-expanded="false" aria-controls="admin-sidebar" aria-label="Open admin menu">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <p class="text-sm text-slate-400">{{ auth()->user()->name }}</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="text-sm text-cyan-200 hover:text-white">View site ↗</a>
        </header>
        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
            @if (session('status'))
                <p role="status" class="mb-6 rounded-xl border border-emerald-300/20 bg-emerald-300/10 px-4 py-3 text-sm text-emerald-200">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-rose-300/20 bg-rose-300/10 px-4 py-3 text-sm text-rose-200">
                    <p class="font-semibold">Please correct the following:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
