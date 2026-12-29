{{-- Carte d'élément de la page service : à placer dans .project-item-wrapper --}}
@props(['icon', 'title', 'meta', 'href', 'label', 'external' => true])

<div class="single-item">
    <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
    <div class="content">
        <h3 class="title">{{ $title }}</h3>
        <p>{{ $meta }}</p>
        <a href="{{ $href }}" class="rts-btn text-btn" @if ($external) target="_blank" rel="noopener" @endif>{{ $label }}<span class="visually-hidden"> : {{ $title }}</span> <i class="fa-regular {{ $external ? 'fa-arrow-down' : 'fa-arrow-right' }}" aria-hidden="true"></i></a>
    </div>
</div>
