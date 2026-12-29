@php($images = asset('theme/assets/images/about').'/')

<x-layout title="Présentation" description="Histoire, rôle et organisation de la FIPME, première organisation patronale des PME ivoiriennes.">
    <x-page-header title="Présentation" intro="Première organisation patronale des PME ivoiriennes, au service des entreprises depuis 1995." parent="La FIPME" image="1" />

    <section class="rts-about-area about-three rts-section-gap">
        <div class="container">
            <div class="rts-about-wrapper-three">
                <div class="row align-items-center gy-5">
                    <div class="col-xl-6">
                        <div class="about-image-area inner-about">
                            <img class="about-thumb thumb" src="{{ $images }}04.webp" width="323" height="323" alt="" loading="lazy">
                            <img class="about-thumb-two thumb" src="{{ $images }}03.webp" width="323" height="323" alt="" loading="lazy">
                            <span class="triangle-shape fipme-shape" style="--shape: url('{{ $images }}triangle.svg')" aria-hidden="true"></span>
                            <span class="circle-shape" aria-hidden="true"><img src="{{ $images }}circle.svg" alt=""></span>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="rts-about-content-area">
                            <x-section-title eyebrow="Notre histoire" title="Née de la volonté des entrepreneurs" variant="three">
                                <p class="desc">Au milieu des années 1990, l’État ivoirien souhaite un interlocuteur unique pour les PME et PMI. Les organisations professionnelles y répondent en créant la fédération en 1995, autour de Jean-Baptiste Amethier, son premier président.</p>
                            </x-section-title>
                            <div class="content-item-wrapper">
                                @foreach ([['fa-handshake', 'Un dialogue direct avec l’État'], ['fa-people-group', 'Tous les secteurs réunis']] as [$icon, $label])
                                    <div class="single-item">
                                        <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                        <p class="title h5">{{ $label }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <p>Aujourd’hui, la FIPME est une confédération : elle réunit des associations, des fédérations, des syndicats et des groupements de tous les secteurs. Elle facilite le dialogue entre l’État et les entreprises, et prend part aux décisions qui les concernent.</p>
                            <div class="fipme-actions">
                                <a href="{{ route('presidents') }}" class="rts-btn btn-primary">Nos présidents <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('library') }}" class="rts-btn btn-primary-2">Statuts et documents</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-stats variant="cards" />

    <section class="rts-service-area rts-section-gap">
        <div class="container">
            <x-section-title eyebrow="Comprendre la FIPME" title="Une organisation proche du terrain" variant="two" watermark="FIPME" center />
            <div class="rts-service-wrapper-two">
                <div class="row g-4">
                    @foreach ([
                        ['fa-bullseye-arrow', 'Nos missions', 'Unir, coordonner, défendre, financer et représenter.', 'missions'],
                        ['fa-sitemap', 'Gouvernance', 'Un Conseil d’administration élu par les membres.', 'governance'],
                        ['fa-diagram-project', 'Commissions', 'Huit commissions techniques qui préparent nos positions.', 'commissions'],
                        ['fa-map-location-dot', 'Représentations', 'Des relais dans toutes les régions du pays.', 'representations'],
                    ] as [$icon, $title, $text, $route])
                        <div class="col-xl-3 col-md-6">
                            <x-icon-card :$icon :$title :$text :href="route($route)" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner eyebrow="Adhérer" title="Votre entreprise a sa place dans la fédération" :href="route('membership.companies')" label="Rejoindre la FIPME" />
</x-layout>
