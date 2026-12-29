{{-- Carte d'équipe du thème : à placer dans .rts-team-wrapper --}}
@props(['name', 'role', 'href' => null, 'label' => null])

<div {{ $attributes->class('single-team') }}>
    <div class="content">
        <h3 class="title">{{ $name }}</h3>
        <p class="role">{{ $role }}</p>
    </div>
    <div class="team-thumb"><x-avatar :name="$name" /></div>
    @if ($href)
        <a href="{{ $href }}" class="text-btn">{{ $label }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
    @endif
</div>
