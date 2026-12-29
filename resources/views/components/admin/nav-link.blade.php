@props(['route', 'icon', 'label', 'active' => null, 'badge' => 0, 'badgeLabel' => ''])

@php($isActive = request()->routeIs($active ?? $route))

<a @class(['nav-link-item', 'active' => $isActive]) href="{{ route($route) }}" title="{{ $label }}" @if ($isActive) aria-current="page" @endif>
    <i class="bi {{ $icon }}" aria-hidden="true"></i><span class="nav-label">{{ $label }}</span>
    @if ($badge)
        <span class="nav-badge">{{ $badge }}<span class="visually-hidden"> {{ $badgeLabel }}</span></span>
    @endif
</a>
