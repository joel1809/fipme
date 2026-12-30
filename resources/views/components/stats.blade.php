{{-- variant : counter (chiffres nus, sous les slides de l'accueil), cards (vignettes sur bandeau sombre, accueil 3) --}}
@props(['variant' => 'counter'])

@php
    $site = config('fipme.site');
    $stats = [...$site['stats'], ['value' => now()->year - $site['founded_year'], 'label' => 'Ans au service des PME']];
@endphp

@if ($variant === 'cards')
    <section class="rts-contact-stats-area pt-60" aria-label="La FIPME en chiffres">
        <div class="container">
            <x-section-title eyebrow="En chiffres" title="{{ $site['legal_name'] }} : {{ lcfirst($site['slogan']) }}" variant="three" light />
            <div class="rts-contact-stats-wrapper">
                <dl class="row g-4">
                    @foreach ($stats as $stat)
                        <div class="col-xl-3 col-md-6">
                            <div class="single-contact-stats">
                                <div class="thumb"><img src="{{ asset('theme/assets/images/counter/'.$loop->iteration.'.webp') }}" width="110" height="120" alt="" loading="lazy"></div>
                                <div class="content">
                                    <dd class="stats"><span class="counter">{{ $stat['value'] }}</span></dd>
                                    <dt class="desc">{{ $stat['label'] }}</dt>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>
@else
    <section class="rts-counter-area" aria-label="La FIPME en chiffres">
        <div class="container">
            <dl class="rts-counter-wrapper">
                @foreach ($stats as $stat)
                    <div class="single-counter">
                        <dd class="value"><span class="counter">{{ $stat['value'] }}</span></dd>
                        <dt class="desc">{{ $stat['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
@endif
