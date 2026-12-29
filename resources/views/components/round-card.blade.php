{{-- Carte centrée de l'accueil 3 : à placer dans .rts-service-area > .rts-service-wrapper-three --}}
@props(['icon', 'title', 'text'])

<div {{ $attributes->class('single-item') }}>
    <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
    <div class="content">
        <h3 class="title">{{ $title }}</h3>
        <p class="desc">{{ $text }}</p>
    </div>
</div>
