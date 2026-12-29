@php
    $images = asset('theme/assets/images/faq').'/';
    $sectors = config('fipme.network.sectors');
@endphp

<x-layout title="Secteurs d’activités" description="Agriculture, industrie, services, numérique : les secteurs représentés au sein de la FIPME.">
    <x-page-header title="Secteurs d’activités" intro="De l’agriculture au numérique, toute l’économie réelle est représentée." parent="Réseau" image="4" />

    <section class="rts-faq-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ $images }}4.webp')">
        <div class="container">
            <div class="rts-faq-wrapper">
                <div class="row gy-5">
                    <div class="col-xl-6">
                        <div class="rts-faq-content-area">
                            <x-section-title eyebrow="Nos secteurs" title="Des métiers de toute l’économie" variant="three" />
                            <div class="rts-faq-accordions-area">
                                <div class="accordion" id="secteurs">
                                    @foreach ($sectors as $sector)
                                        <div class="accordion-item">
                                            <h3 class="accordion-header" id="secteur-{{ $loop->iteration }}">
                                                <button @class(['accordion-button', 'collapsed' => ! $loop->first]) type="button" data-bs-toggle="collapse" data-bs-target="#metiers-{{ $loop->iteration }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="metiers-{{ $loop->iteration }}">
                                                    <i class="fa-light {{ $sector['icon'] }}" aria-hidden="true"></i> {{ $sector['title'] }}
                                                </button>
                                            </h3>
                                            <div id="metiers-{{ $loop->iteration }}" @class(['accordion-collapse collapse', 'show' => $loop->first]) aria-labelledby="secteur-{{ $loop->iteration }}">
                                                <ul class="accordion-body fipme-tags">
                                                    @foreach ($sector['items'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="rts-faq-image-area">
                            <img class="image one" src="{{ $images }}1.webp" alt="" loading="lazy">
                            <img class="image two" src="{{ $images }}2.webp" alt="" loading="lazy">
                            <img class="image three" src="{{ $images }}3.webp" alt="" loading="lazy">
                            <div class="faq-counter-area">
                                <p class="counter-no h2"><span class="counter">{{ config('fipme.site.stats.0.value') }}</span></p>
                                <p class="desc">secteurs d’activités</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner eyebrow="Réseau" title="Trouvez l’organisation de votre métier" :href="route('members')" label="Voir les organisations membres" />
</x-layout>
