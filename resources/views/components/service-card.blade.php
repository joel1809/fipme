@props(['icon', 'title', 'image', 'text' => null, 'number' => null, 'href' => null, 'label' => 'En savoir plus'])

<div {{ $attributes->class('service-item') }}>
    <div class="service-top-area">
        <div class="icon-number-area">
            <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
            @if ($number)
                <span class="number" aria-hidden="true">{{ sprintf('%02d', $number) }}</span>
            @endif
        </div>
        <div class="service-image"><img src="{{ asset('theme/assets/images/'.$image) }}" alt="" loading="lazy"></div>
    </div>
    <div class="service-content-area">
        <h3 class="title">@if ($href)<a href="{{ $href }}">{{ $title }}</a>@else{{ $title }}@endif</h3>
        @if ($text)
            <p class="desc">{{ $text }}</p>
        @endif
        {{ $slot }}
        @if ($href)
            <a href="{{ $href }}" class="rts-btn btn-primary-2">{{ $label }}<span class="visually-hidden"> : {{ $title }}</span> <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
        @endif
    </div>
</div>
