{{-- Bandeau d'appel de l'accueil 2 : titre, information, bouton --}}
@props(['title', 'icon', 'info', 'value', 'valueHref' => null, 'href', 'label', 'external' => false])

<div {{ $attributes->class('rts-cta-wrapper-four fipme-bg fipme-bg--solid') }} style="--bg: url('{{ asset('theme/assets/images/cta/bg.webp') }}')">
    <div class="cta-content-area">
        <h2 class="title">{{ $title }}</h2>
        <div class="cta-info">
            <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
            <div class="content">
                <span>{{ $info }}</span>
                @if ($valueHref)
                    <a href="{{ $valueHref }}">{{ $value }}</a>
                @else
                    <strong>{{ $value }}</strong>
                @endif
            </div>
        </div>
        <a href="{{ $href }}" class="rts-btn btn-primary" @if ($external) target="_blank" rel="noopener" @endif>{{ $label }} <i class="fa-regular {{ $external ? 'fa-arrow-down' : 'fa-arrow-right' }}" aria-hidden="true"></i></a>
    </div>
</div>
