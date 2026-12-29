{{-- variant : line (accueil 1), two (filets de part et d'autre), three (pastille) --}}
@props(['title', 'eyebrow' => null, 'variant' => 'line', 'center' => false, 'light' => false, 'watermark' => null, 'heading' => 'h2'])

<div {{ $attributes->class(['rts-section-title', 'text-center' => $center]) }}>
    @if ($watermark)
        <span class="big-title" aria-hidden="true">{{ $watermark }}</span>
    @endif
    @if ($eyebrow)
        <p @class([['line' => 'subtitle', 'two' => 'subtitle-two', 'three' => 'subtitle-three'][$variant], 'cw' => $light])>{{ $eyebrow }}</p>
    @endif
    <{{ $heading }} @class(['title rts-slide-anim', 'cw' => $light])>{{ $title }}</{{ $heading }}>
    {{ $slot }}
</div>
