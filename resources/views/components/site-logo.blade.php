@props(['settings'])

@php
    $profileName = $settings?->localized('hero_heading') ?: __('Joy Dey');
    $defaultLogoPath = 'assets/itsjoy-logo-dark.png';
    $logoPath = $settings?->logo_path;
    $logoUrl = $logoPath ? asset('storage/'.$logoPath) : asset($defaultLogoPath);
    $hasLogo = $logoPath !== null || file_exists(public_path($defaultLogoPath));
@endphp

<a href="{{ route('home') }}#home" class="site-logo text-xl font-extrabold tracking-tight text-white" aria-label="{{ $profileName }}.dev">
    @if ($hasLogo)
        <img src="{{ $logoUrl }}" alt="{{ $profileName }} logo" class="h-10 max-w-40 object-contain" data-site-logo>
        <span class="site-logo-fallback text-xl font-extrabold tracking-tight" hidden>{{ $profileName }}<span class="text-brand-500">.dev</span></span>
    @else
        {{ $profileName }}<span class="text-brand-500">.dev</span>
    @endif
</a>
