{{-- Carte à bandeau de l'accueil 2 : à placer dans .rts-service-area > .rts-service-wrapper-two --}}
@props(['icon', 'title', 'text' => null, 'href' => null, 'label' => 'En savoir plus', 'footer' => null])

<div {{ $attributes->class('single-item') }}>
    <div class="service-inner">
        <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
        <div class="content">
            <h3 class="title">@if ($href)<a href="{{ $href }}">{{ $title }}</a>@else{{ $title }}@endif</h3>
            @if ($text)
                <p class="desc">{{ $text }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
    @if ($href || $footer)
        <div class="service-btn">
            @if ($href)
                <a href="{{ $href }}" class="rts-link">{{ $label }}<span class="visually-hidden"> : {{ $title }}</span></a>
            @else
                {{ $footer }}
            @endif
        </div>
    @endif
</div>
