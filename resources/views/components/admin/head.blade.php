@props(['title'])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>{{ $title }} – Administration FIPME</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('dashboard/assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('dashboard/assets/css/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('dashboard/assets/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
{{-- Chargé avant l’affichage : le mode clair ou sombre choisi s’applique sans clignotement --}}
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>
