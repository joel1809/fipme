@props(['icon', 'label', 'value', 'href'])

<div class="col-6 col-xl-3">
    <a class="card kpi-card" href="{{ $href }}">
        <span class="kpi-icon"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
        <span class="kpi-label">{{ $label }}</span>
        <span class="kpi-value">{{ $value }}</span>
        <span class="kpi-meta">{{ $slot }}</span>
    </a>
</div>
