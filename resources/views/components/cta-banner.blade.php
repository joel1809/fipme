@props(['title', 'href', 'label', 'eyebrow' => null])

<section class="rts-cta-area-two fipme-photo" style="--bg: url('{{ asset('theme/assets/images/cta/02.webp') }}')">
    <div class="container">
        <div class="cta-content-wrapper">
            <x-section-title :$eyebrow :$title center light>
                <a href="{{ $href }}" class="rts-btn btn-primary fipme-btn-accent">{{ $label }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
            </x-section-title>
        </div>
    </div>
</section>
