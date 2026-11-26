<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin sign in · {{ config('app.name', 'Portfolio') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 px-5 py-12 text-slate-100">
    <main class="w-full max-w-md rounded-3xl border border-white/10 bg-slate-900 p-7 shadow-2xl sm:p-9">
        <a href="{{ route('home') }}" class="text-sm text-cyan-200 hover:text-white">← Back to portfolio</a>
        <p class="mt-8 text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Private area</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Administrator sign in</h1>
        <p class="mt-3 text-sm leading-6 text-slate-400">Accounts are provisioned from the command line. Public registration is disabled.</p>
        @if ($errors->any())
            <p role="alert" class="mt-6 rounded-xl border border-rose-300/20 bg-rose-300/10 px-4 py-3 text-sm text-rose-200">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-5">
            @csrf
            <label class="form-label">Email
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </label>
            <label class="form-label">Password
                <input class="form-input" type="password" name="password" autocomplete="current-password" required>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-slate-800 text-cyan-300 focus:ring-cyan-300"> Remember me</label>
            <button class="w-full rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Sign in</button>
        </form>
    </main>
</body>
</html>
