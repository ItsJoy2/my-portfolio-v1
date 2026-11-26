<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="description" content="{{ $settings?->localized('meta_description') ?? __('Joy Dey, Full Stack Developer specializing in PHP, Laravel, and modern web applications.') }}" />
  <title>{{ $settings?->localized('site_title') ?? __('Joy Dey | Full Stack Developer') }}</title>
  <x-site-favicon :settings="$settings" />

  <!-- Google Font: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    /* =====================================================
       CUSTOM STYLES
       ===================================================== */

    :root {
      --glow: rgba(99, 102, 241, 0.4);
      --ease-premium: cubic-bezier(0.22, 1, 0.36, 1);
    }

    html { scroll-behavior: smooth; }
    section[id] { scroll-margin-top: 5rem; }

    /* Custom scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #070b16; }
    ::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, #6366f1, #a855f7);
      border-radius: 999px;
    }
    ::-webkit-scrollbar-thumb:hover { background: #4f46e5; }
    html { scrollbar-width: thin; scrollbar-color: #6366f1 #070b16; }

    /* Background: soft animated glow blobs */
    .bg-glow {
      position: fixed;
      inset: 0;
      z-index: -1;
      overflow: hidden;
      pointer-events: none;
    }
    .bg-glow span {
      position: absolute;
      width: 32rem;
      height: 32rem;
      border-radius: 50%;
      filter: blur(120px);
      opacity: 0.22;
      animation: float-blob 18s ease-in-out infinite;
    }
    .bg-glow span:nth-child(1) { background: #6366f1; top: -10rem; left: -10rem; }
    .bg-glow span:nth-child(2) { background: #a855f7; bottom: -12rem; right: -10rem; animation-delay: -9s; }
    @keyframes float-blob {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(60px, -40px) scale(1.1); }
    }

    /* Glassmorphism surfaces */
    .glass {
      background: rgba(15, 23, 42, 0.55);
      -webkit-backdrop-filter: blur(14px);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }

    /* Header scrolled state */
    .site-header { transition: background-color .4s ease, box-shadow .4s ease; }
    .site-header.is-scrolled {
      background-color: rgba(7, 11, 22, 0.75);
      box-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.8);
    }

    /* Nav underline */
    .nav-link { position: relative; }
    .nav-link::after {
      content: "";
      position: absolute;
      left: 0; right: 0; bottom: -6px;
      height: 2px;
      border-radius: 2px;
      background: linear-gradient(90deg, #6366f1, #a855f7);
      scale: 0 1;
      transform-origin: left center;
      transition: scale .4s var(--ease-premium);
    }
    .nav-link:hover::after,
    .nav-link.is-active::after { scale: 1 1; }
    .nav-link:hover, .nav-link.is-active { color: #a5b4fc; }

    /* Scroll reveal (uses transform; hover uses translate/scale so they don't conflict) */
    .reveal {
      opacity: 0;
      transform: translateY(32px);
      transition: opacity .8s var(--ease-premium), transform .8s var(--ease-premium);
      transition-delay: var(--delay, 0ms);
    }
    .reveal.is-visible { opacity: 1; transform: none; }

    /* Gradient text */
    .text-gradient {
      background: linear-gradient(90deg, #818cf8, #c084fc);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    /* Hero watermark and drifting particle grid */
    .hero-watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      z-index: 1;
      transform: translate(-50%, -50%);
      font-size: 16rem;
      font-weight: 800;
      line-height: 1;
      opacity: .12;
      pointer-events: none;
      user-select: none;
      white-space: nowrap;
    }
    .hero-particles {
      position: absolute;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      opacity: .28;
      background-image: radial-gradient(circle, rgba(165, 180, 252, .75) 1px, transparent 1.5px),
        radial-gradient(circle, rgba(192, 132, 252, .55) 1px, transparent 1.5px);
      background-position: 0 0, 24px 32px;
      background-size: 48px 48px, 72px 72px;
      mask-image: linear-gradient(to bottom, transparent, #000 18%, #000 78%, transparent);
      animation: particle-drift 28s linear infinite;
    }
    @keyframes particle-drift {
      to { background-position: 48px 24px, 96px 88px; }
    }
    @media (min-width: 640px) and (max-width: 1023px) {
      .hero-watermark { font-size: 20rem; }
    }

    /* Buttons: hover scale + glow */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      padding: .75rem 1.5rem;
      border-radius: .75rem;
      font-weight: 600;
      transition: scale .35s var(--ease-premium), box-shadow .35s ease, background-color .3s ease, border-color .3s ease, color .3s ease;
    }
    .btn:hover { scale: 1.05; }
    .btn:active { scale: .97; }
    .btn-primary {
      background: linear-gradient(135deg, #6366f1, #7c3aed);
      color: #fff;
      box-shadow: 0 10px 25px -10px var(--glow);
    }
    .btn-primary:hover { box-shadow: 0 16px 36px -10px var(--glow), 0 0 0 4px rgba(99, 102, 241, .15); }
    .btn-ghost {
      color: #e2e8f0;
      border: 1px solid rgba(148, 163, 184, .3);
      background: rgba(255, 255, 255, .03);
    }
    .btn-ghost:hover { border-color: #818cf8; color: #c7d2fe; box-shadow: 0 8px 24px -10px var(--glow); }
    .btn:disabled { opacity: .6; cursor: not-allowed; }

    /* Project cards: lift, glow, image zoom, cursor spotlight */
    .project-card {
      position: relative;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      border-radius: 1.25rem;
      background: rgba(15, 23, 42, .6);
      -webkit-backdrop-filter: blur(12px);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, .08);
      transition: translate .5s var(--ease-premium), scale .5s var(--ease-premium), box-shadow .5s ease, border-color .4s ease;
    }
    .project-card:hover {
      translate: 0 -8px;
      scale: 1.02;
      border-color: rgba(129, 140, 248, .5);
      box-shadow: 0 25px 50px -12px var(--glow), 0 0 0 1px rgba(99, 102, 241, .15);
    }
    .project-card::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      opacity: 0;
      background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 50%), rgba(129, 140, 248, .18), transparent 45%);
      transition: opacity .4s ease;
    }
    .project-card:hover::before { opacity: 1; }
    .project-thumb {
      position: relative;
      height: 11rem;
      overflow: hidden;
      background: linear-gradient(135deg, #1e1b4b, #312e81 50%, #4c1d95);
    }
    .project-thumb .thumb-initials {
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      font-size: 3rem;
      font-weight: 800;
      letter-spacing: .05em;
      color: rgba(255, 255, 255, .85);
      transition: scale .6s var(--ease-premium);
    }
    .project-card:hover .thumb-initials { scale: 1.08; }

    /* Skill and tag chips */
    .chip {
      padding: .45rem .9rem;
      border-radius: .6rem;
      font-size: .875rem;
      font-weight: 500;
      color: #c7d2fe;
      background: rgba(99, 102, 241, .12);
      border: 1px solid rgba(99, 102, 241, .25);
      transition: translate .3s var(--ease-premium), box-shadow .3s ease;
    }
    .chip:hover { translate: 0 -3px; box-shadow: 0 8px 20px -8px var(--glow); }
    .tag {
      padding: .25rem .6rem;
      border-radius: .4rem;
      font-size: .75rem;
      font-weight: 500;
      color: #cbd5e1;
      background: rgba(148, 163, 184, .12);
    }

    /* Stat cards */
    .stat-card {
      padding: 1.5rem;
      border-radius: 1rem;
      background: rgba(15, 23, 42, .6);
      border: 1px solid rgba(255, 255, 255, .08);
      transition: translate .4s var(--ease-premium), box-shadow .4s ease, border-color .4s ease;
    }
    .stat-card:hover {
      translate: 0 -6px;
      border-color: rgba(129, 140, 248, .4);
      box-shadow: 0 20px 40px -15px var(--glow);
    }

    /* Social icon buttons */
    .social-link {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      padding: .75rem 1rem;
      border-radius: .75rem;
      color: #cbd5e1;
      background: rgba(255, 255, 255, .03);
      border: 1px solid rgba(255, 255, 255, .08);
      font-size: .9rem;
      font-weight: 500;
      transition: scale .35s var(--ease-premium), background-color .3s ease, color .3s ease, box-shadow .35s ease, border-color .3s ease;
    }
    .social-link:hover {
      scale: 1.04;
      color: #fff;
      background: rgba(99, 102, 241, .18);
      border-color: rgba(129, 140, 248, .5);
      box-shadow: 0 10px 25px -10px var(--glow);
    }

    /* Form inputs */
    .form-input {
      width: 100%;
      padding: .75rem 1rem;
      border-radius: .75rem;
      background: rgba(15, 23, 42, .6);
      border: 1px solid rgba(148, 163, 184, .2);
      color: #e2e8f0;
      outline: none;
      transition: border-color .3s ease, box-shadow .3s ease;
    }
    .form-input::placeholder { color: #64748b; }
    .form-input:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 4px rgba(99, 102, 241, .18);
    }

    /* Respect reduced motion */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
      }
      .reveal { opacity: 1; transform: none; }
      .hero-particles { animation: none; }
    }
  </style>
</head>

<body class="bg-ink text-slate-300 font-sans antialiased selection:bg-brand-600 selection:text-white">
  @php
    $profileName = $settings?->localized('hero_heading') ?: __('Joy Dey');
    $profileInitials = collect(preg_split('/\s+/', trim($profileName)) ?: [])
      ->take(2)
      ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
      ->implode('');
  @endphp

  <!-- Animated background glow -->
  <div class="bg-glow" aria-hidden="true"><span></span><span></span></div>
  <x-custom-cursor />
  <x-site-header :settings="$settings" />

  <main>

    <!-- =========================================================
         1. HERO
         ========================================================= -->
    <section id="home" class="min-h-screen flex items-center pt-28 pb-20 relative overflow-hidden">
      <div class="hero-particles" aria-hidden="true"></div>
      <div class="hero-watermark text-gradient lg:hidden" aria-hidden="true">{{ $profileInitials }}</div>
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid lg:grid-cols-2 gap-14 items-center relative z-10">

        <div class="text-center lg:text-left">
          <span class="reveal inline-flex items-center gap-2 px-3 py-1 mb-6 text-xs font-semibold tracking-wider uppercase rounded-full bg-brand-500/10 text-brand-400 border border-brand-500/25">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-400 animate-pulse"></span>
            {{ $settings?->localized('hero_kicker') ?? __('Open to opportunities') }}
          </span>

          <h1 class="reveal text-5xl sm:text-6xl font-extrabold tracking-tight text-white leading-[1.05]" style="--delay:100ms">
            {{ __('Hi, I\'m') }} <span class="text-gradient">{{ $profileName }}</span>
          </h1>

          <p class="reveal mt-4 text-xl sm:text-2xl font-semibold text-slate-200" style="--delay:200ms">
            {{ $settings?->localized('hero_role') ?? __('Full Stack Developer') }}
          </p>

          <p class="reveal mt-6 text-lg text-slate-400 leading-relaxed max-w-xl mx-auto lg:mx-0" style="--delay:300ms">
            {{ $settings?->localized('hero_subheading') ?? __('Passionate Full Stack Developer with expertise in building robust web applications, scalable backends, and modern user interfaces. Dedicated to writing clean code and turning complex ideas into seamless digital experiences.') }}
          </p>

          <div class="reveal mt-10 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start" style="--delay:400ms">
            <a href="#projects" class="btn btn-primary">
              {{ __('View Work') }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="#contact" class="btn btn-ghost">
              {{ __('Contact Me') }} <i data-lucide="mail" class="w-4 h-4"></i>
            </a>
          </div>
        </div>

        <!-- Profile avatar with glow ring -->
        <div class="reveal hidden lg:flex justify-center" style="--delay:250ms">
          <div class="relative">
            <div class="absolute -inset-6 rounded-full bg-gradient-to-tr from-brand-500 to-accent opacity-30 blur-3xl"></div>
            <div class="relative w-64 h-64 sm:w-80 sm:h-80 rounded-full p-[3px] bg-gradient-to-tr from-brand-500 via-accent to-brand-400">
              <div class="glass w-full h-full rounded-full flex items-center justify-center bg-ink">
                <span class="text-7xl sm:text-8xl font-extrabold text-gradient select-none">{{ $profileInitials }}</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- =========================================================
         2. ABOUT
         ========================================================= -->
    <section id="about" class="py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="reveal text-center max-w-2xl mx-auto mb-16">
          <p class="text-sm font-semibold uppercase tracking-widest text-brand-400">{{ __('About') }}</p>
          <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ $settings?->localized('about_heading') ?? __('Who I am') }}</h2>
        </header>

        <div class="grid lg:grid-cols-2 gap-12 items-start">
          <div class="reveal space-y-5 text-slate-400 leading-relaxed text-lg">
            @foreach (preg_split('/\R{2,}/', trim($settings?->localized('about_content') ?? __('I build end-to-end web applications, from the server logic and database design to the interfaces people actually use. My work centers on dependable backends and front ends that feel fast and intentional.'))) ?: [] as $paragraph)
              <p>{{ trim($paragraph) }}</p>
            @endforeach
          </div>

          <div class="grid grid-cols-2 gap-5">
            @foreach ($aboutStats as $stat)
              <div class="reveal stat-card" style="--delay:{{ $loop->index * 100 }}ms">
                <i data-lucide="{{ $stat['icon'] }}" class="w-7 h-7 text-brand-400 mb-3"></i>
                <p class="text-3xl font-extrabold text-white">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm font-medium text-slate-200">{{ $stat['label'] }}</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ $stat['description'] }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         3. SKILLS
         ========================================================= -->
    <section id="skills" class="py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="reveal text-center max-w-2xl mx-auto mb-16">
          <p class="text-sm font-semibold uppercase tracking-widest text-brand-400">{{ __('Skills') }}</p>
          <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ __('What I work with') }}</h2>
        </header>

        @if ($skills->isNotEmpty())
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($skills as $skill)
              <article class="reveal stat-card" style="--delay:{{ ($loop->index % 4) * 100 }}ms">
                <i data-lucide="{{ $skill->icon ?: 'code-xml' }}" class="w-8 h-8 text-brand-400 mb-4"></i>
                <h3 class="text-lg font-bold text-white mb-3">{{ $skill->localized('name') }}</h3>
                <p class="text-sm text-slate-400 leading-relaxed">{{ $skill->localized('description') }}</p>
                <span class="tag mt-4 inline-block">{{ $skill->localized('category') ?? __($skill->category) }}</span>
              </article>
            @endforeach
          </div>

          <div class="reveal mt-12 flex flex-wrap justify-center gap-3">
            @foreach ($skills as $skill)
              <span class="chip">{{ $skill->localized('name') }}</span>
            @endforeach
          </div>
        @else
          <p class="text-center text-slate-400">{{ __('Skills will be added soon.') }}</p>
        @endif
      </div>
    </section>

    <!-- =========================================================
         4. PROJECTS
         ========================================================= -->
    <section id="projects" class="py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="reveal text-center max-w-2xl mx-auto mb-16">
          <p class="text-sm font-semibold uppercase tracking-widest text-brand-400">{{ __('Projects') }}</p>
          <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Selected work') }}</h2>
          <p class="mt-4 text-slate-400">{{ __('Live platforms I\'ve built and shipped.') }}</p>
        </header>

        @if ($projects->isNotEmpty())
          <div class="grid md:grid-cols-2 gap-8">
            @foreach ($projects as $project)
              <article class="reveal project-card group" style="--delay:{{ ($loop->index % 2) * 100 }}ms">
                @if ($project->thumbnail)
                  <div class="project-thumb">
                    <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="{{ $project->localized('title') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                  </div>
                @else
                  <div class="project-thumb">
                    <div class="thumb-initials">{{ collect(preg_split('/\s+/', trim($project->localized('title'))) ?: [])->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}</div>
                  </div>
                @endif
                <div class="p-7 flex flex-col flex-grow relative z-[2]">
                  <h3 class="text-xl font-bold text-white">{{ $project->localized('title') }}</h3>
                  <p class="mt-3 text-slate-400 text-sm leading-relaxed flex-grow">{{ $project->localized('description') }}</p>
                  @if ($project->tech_stack)
                    <div class="mt-5 flex flex-wrap gap-2">
                      @foreach ($project->tech_stack as $technology)
                        <span class="tag">{{ $technology }}</span>
                      @endforeach
                    </div>
                  @endif
                  <div class="mt-7 flex flex-wrap gap-3">
                    @if ($project->github_url)
                      <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost !py-2 !px-4 !text-sm">
                        <i data-lucide="github" class="w-4 h-4"></i> {{ __('GitHub') }}
                      </a>
                    @endif
                    @if ($project->live_url)
                      <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary !py-2 !px-4 !text-sm">
                        <i data-lucide="external-link" class="w-4 h-4"></i> {{ __('Live Demo') }}
                      </a>
                    @endif
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        @else
          <p class="text-center text-slate-400">{{ __('Projects will be added soon.') }}</p>
        @endif
      </div>
    </section>

    <!-- =========================================================
         5. BLOG
         ========================================================= -->
    <section id="blog" class="py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="reveal flex flex-col gap-5 text-center sm:flex-row sm:items-end sm:justify-between sm:text-left">
          <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-400">{{ __('Blog') }}</p>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Notes & ideas') }}</h2>
            <p class="mt-4 text-slate-400">{{ __('Thoughts, tutorials, and things I learn along the way.') }}</p>
          </div>
          <a href="{{ route('blogs.index') }}" class="btn btn-ghost self-center sm:self-auto">
            {{ __('Browse all posts') }} <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
          </a>
        </header>

        @if ($blogs->isNotEmpty())
          <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($blogs as $blog)
              <article class="reveal project-card">
                <a href="{{ route('blogs.show', $blog->slug) }}" class="flex h-full flex-col">
                  @if ($blog->thumbnail)
                    <img src="{{ asset('storage/'.$blog->thumbnail) }}" alt="" class="aspect-[16/10] w-full object-cover">
                  @else
                    <div class="project-thumb">
                      <div class="thumb-initials"><i data-lucide="book-open-text" class="h-12 w-12"></i></div>
                    </div>
                  @endif
                  <div class="flex flex-1 flex-col p-6">
                    <p class="text-xs font-medium uppercase tracking-wide text-brand-400">{{ $blog->created_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</p>
                    <h3 class="mt-3 text-xl font-bold text-white">{{ $blog->localized('title') }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-400">{{ \Illuminate\Support\Str::limit(strip_tags($blog->localized('content')), 135) }}</p>
                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-400">{{ __('Read article') }} <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
                  </div>
                </a>
              </article>
            @endforeach
          </div>
        @else
          <p class="mt-10 rounded-2xl border border-white/10 bg-white/[0.03] p-8 text-center text-slate-400">{{ __('New articles are on the way. Check back soon.') }}</p>
        @endif
      </div>
    </section>

    <!-- =========================================================
         6. CONTACT
         ========================================================= -->
    <section id="contact" class="py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <header class="reveal text-center max-w-2xl mx-auto mb-16">
          <p class="text-sm font-semibold uppercase tracking-widest text-brand-400">{{ __('Contact') }}</p>
          <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Let\'s build something') }}</h2>
          <p class="mt-4 text-slate-400">{{ __('Have a project in mind or just want to say hello? Send me a message.') }}</p>
        </header>

        <div class="grid lg:grid-cols-5 gap-10">

          <!-- Contact form -->
          <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="reveal lg:col-span-3 glass rounded-2xl p-8 space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">{{ __('Name') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="{{ __('Your name') }}" class="form-input" />
                @error('name')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
              </div>
              <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">{{ __('Email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="254" autocomplete="email" placeholder="you@example.com" class="form-input" />
                @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
              </div>
            </div>
            <div>
              <label for="subject" class="block text-sm font-medium text-slate-300 mb-1.5">{{ __('Subject') }}</label>
              <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="180" placeholder="{{ __('Project inquiry') }}" class="form-input" />
              @error('subject')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="message" class="block text-sm font-medium text-slate-300 mb-1.5">{{ __('Message') }}</label>
              <textarea id="message" name="message" rows="5" required maxlength="10000" placeholder="{{ __('Tell me about your project...') }}" class="form-input resize-none">{{ old('message') }}</textarea>
              @error('message')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
            </div>

            @if (session('contact_success'))
              <p class="text-sm font-medium text-emerald-400" role="status">{{ session('contact_success') }}</p>
            @endif

            <button type="submit" id="submit-btn" class="btn btn-primary w-full">
              {{ __('Send Message') }} <i data-lucide="send" class="w-4 h-4"></i>
            </button>
          </form>

          <!-- Social links -->
          <aside class="reveal lg:col-span-2 space-y-6">
            <div class="glass rounded-2xl p-7">
              <h3 class="text-lg font-bold text-white mb-5">{{ __('Connect with me') }}</h3>
              <div class="grid gap-3">
                @foreach ([
                  ['url' => $settings?->github_url, 'label' => __('GitHub'), 'icon' => 'github'],
                  ['url' => $settings?->linkedin_url, 'label' => __('LinkedIn'), 'icon' => 'linkedin'],
                  ['url' => $settings?->facebook_url, 'label' => __('Facebook'), 'icon' => 'facebook'],
                  ['url' => $settings?->instagram_url, 'label' => __('Instagram'), 'icon' => 'instagram'],
                  ['url' => $settings?->telegram_url, 'label' => __('Telegram'), 'icon' => 'send'],
                  ['url' => $settings?->whatsapp_url, 'label' => __('WhatsApp'), 'icon' => 'message-circle'],
                ] as $social)
                  @if ($social['url'])
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="social-link">
                      <i data-lucide="{{ $social['icon'] }}" class="w-5 h-5"></i> {{ $social['label'] }}
                    </a>
                  @endif
                @endforeach
              </div>
              @if ($settings?->contact_email)
                <p class="mt-5 border-t border-white/10 pt-5 text-sm text-slate-400">
                  {{ __('Email:') }} <a class="text-brand-400 hover:text-white" href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
                </p>
              @endif
            </div>
          </aside>

        </div>
      </div>
    </section>

  </main>

  <!-- =========================================================
       FOOTER
       ========================================================= -->
  <footer class="border-t border-white/5 bg-ink/80">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
      <a href="#home" class="text-lg font-extrabold text-white">{{ $profileName }}<span class="text-brand-500">.dev</span></a>
      <nav aria-label="{{ __('Footer navigation') }}">
        <ul class="flex flex-wrap justify-center gap-6 text-sm text-slate-400">
          <li><a href="#about" class="hover:text-white transition-colors">{{ __('About') }}</a></li>
          <li><a href="#skills" class="hover:text-white transition-colors">{{ __('Skills') }}</a></li>
          <li><a href="#projects" class="hover:text-white transition-colors">{{ __('Projects') }}</a></li>
          <li><a href="#blog" class="hover:text-white transition-colors">{{ __('Blog') }}</a></li>
          <li><a href="#contact" class="hover:text-white transition-colors">{{ __('Contact') }}</a></li>
        </ul>
      </nav>
      <p class="text-sm text-slate-500">&copy; {{ now()->year }} {{ $profileName }}. {{ __('All rights reserved.') }}</p>
    </div>
  </footer>

  <!-- Lucide Icons (CDN) -->
  <script src="https://unpkg.com/lucide@0.383.0/dist/umd/lucide.min.js"></script>

  <!-- =========================================================
       VANILLA JAVASCRIPT
       ========================================================= -->
  <script>
    (function () {
      'use strict';

      if (window.lucide) lucide.createIcons();

      const revealEls = document.querySelectorAll('.reveal');
      const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
      revealEls.forEach((element) => revealObserver.observe(element));

      document.querySelectorAll('.project-card').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
          const rect = card.getBoundingClientRect();
          card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
          card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
        });
      });

    })();
  </script>
  @include('components.chat-widget')
</body>
</html>