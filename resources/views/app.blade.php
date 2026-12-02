@php($seo = $page['props']['seo'] ?? null)
<!DOCTYPE html>
<html lang="{{ $page['props']['site']['locale'] ?? 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ $seo['title'] ?? 'Harish-Chandra Research Institute' }}</title>
    @if ($seo)
        <meta name="description" content="{{ $seo['description'] }}">
        <link rel="canonical" href="{{ $seo['canonical'] }}">
        @if ($seo['noindex'])<meta name="robots" content="noindex, nofollow">@endif
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Harish-Chandra Research Institute">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['canonical'] }}">
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta name="twitter:card" content="summary_large_image">
        @if ($seo['jsonLd'])
            <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! json_encode($seo['jsonLd'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
        @endif
    @endif
    <meta name="theme-color" content="#14213d">
    <link rel="icon" href="/favicon.ico">
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    <x-inertia::head />
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <x-inertia::app />
</body>
</html>
