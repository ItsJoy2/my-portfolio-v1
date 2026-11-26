@props(['settings'])

@php
    $defaultFaviconUrl = asset('assets/itsjoy-icon.png');
    $faviconUrl = $settings?->favicon_path
        ? asset('storage/'.$settings->favicon_path)
        : $defaultFaviconUrl;
@endphp

<link rel="icon" type="image/png" href="{{ $faviconUrl }}" data-site-favicon data-fallback-href="{{ $defaultFaviconUrl }}">
