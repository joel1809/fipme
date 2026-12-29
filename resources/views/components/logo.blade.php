@props(['light' => false])

{{-- Un fichier public/images/logo.svg, s’il est ajouté, remplace automatiquement le PNG --}}
@php($file = is_file(public_path('images/logo.svg')) ? 'images/logo.svg' : 'images/logo.png')

<a href="{{ route('home') }}" {{ $attributes->class(['fipme-logo', 'fipme-logo--light' => $light]) }} aria-label="FIPME, retour à l’accueil">
    <img src="{{ asset($file) }}" width="56" height="56" alt="">
    <span class="fipme-logo__name">Fédération Ivoirienne<br>des PME</span>
</a>
