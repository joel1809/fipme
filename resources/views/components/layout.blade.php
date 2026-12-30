@props([
    'title' => null,
    'description' => config('fipme.site.description'),
    'image' => null,
    'type' => 'website',
])

@php
    $site = config('fipme.site');
    $pageTitle = $title ? $title.' – '.$site['name'] : $site['name'].' – '.$site['legal_name'];
    $theme = 'theme/assets/';
@endphp

<!DOCTYPE html>
<html lang="fr" style="--logo-size: {{ $logoSize }}px; --social-icon-size: {{ $socialIconSize }}px; --social-button-size: {{ $socialButtonSize }}px">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:locale" content="fr_CI">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
    @endif
    <meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">

    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    @foreach (['plugins/animate.min', 'plugins/fontawesome-6', 'plugins/swiper.min', 'vendor/bootstrap.min', 'vendor/magnific-popup', 'style'] as $stylesheet)
        <link rel="stylesheet" href="{{ asset($theme.'css/'.$stylesheet.'.css') }}">
    @endforeach
    <link rel="stylesheet" href="{{ asset('css/fipme.css') }}?v={{ filemtime(public_path('css/fipme.css')) }}">

    @stack('head')
</head>
<body class="overflow-x-hidden loaded">
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <x-site-header :social-links="$socialLinks" />

    <main id="contenu">
        {{ $slot }}
    </main>

    <x-site-footer :social-links="$socialLinks" />

    <button type="button" class="rts-back-to-top" aria-label="Revenir en haut de la page">
        <i class="fa-light fa-angles-up" aria-hidden="true"></i>
    </button>

    {{-- fipme.js prépare le balisage (titres animés, menus) : il passe avant main.js, qui initialise le thème. --}}
    <script defer src="{{ asset('js/fipme.js') }}?v={{ filemtime(public_path('js/fipme.js')) }}"></script>
    @foreach (['vendor/jquery.min', 'plugins/bootstrap.min', 'plugins/swiper', 'plugins/isotop', 'plugins/gsap', 'plugins/scroll-trigger', 'plugins/split-text', 'vendor/waypoints', 'plugins/counterup', 'vendor/magnifying-popup', 'main'] as $script)
        <script defer src="{{ asset($theme.'js/'.$script.'.js') }}"></script>
    @endforeach
</body>
</html>
