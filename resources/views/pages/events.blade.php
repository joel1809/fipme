@php
    $images = asset('theme/assets/images').'/';
    $document = $featured?->document;
    $facts = $featured ? array_filter([
        ['icon' => 'fa-calendar-star', 'label' => 'Date', 'value' => $featured->period, 'href' => null],
        ['icon' => 'fa-location-dot', 'label' => 'Lieu', 'value' => $featured->place, 'href' => null],
        ['icon' => 'fa-people-group', 'label' => 'Organisateur', 'value' => 'FIPME', 'href' => null],
        ['icon' => 'fa-book-open', 'label' => 'Document', 'value' => $document?->file_url ? 'À télécharger' : null, 'href' => $document?->file_url],
    ], fn (array $fact): bool => filled($fact['value'])) : [];
@endphp

<x-layout title="Nos événements" description="Les Journées Nationales Promotionnelles des PME et les autres rendez-vous de la FIPME.">
    <x-page-header title="Nos événements" intro="Les Journées Nationales Promotionnelles des PME et nos rendez-vous en région." parent="Actualités" parent-route="articles.index" image="6" />

    <section class="rts-project-details-area rts-section-gap">
        <div class="container">
            @if (! $featured)
                <div class="fipme-empty">
                    <p>Aucun événement n’est annoncé pour le moment.</p>
                    <a href="{{ route('articles.index') }}" class="rts-btn btn-primary">Lire les actualités</a>
                </div>
            @else
                <div class="rts-project-details-wrapper">
                    <div class="rts-project-info-area">
                        <div class="top-info-area">
                            <h2 class="title">{{ $featured->title }}</h2>
                            @if ($featured->url)
                                <a href="{{ $featured->url }}" class="rts-btn btn-primary" target="_blank" rel="noopener">Site officiel <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                            @endif
                        </div>
                        <div class="bottom-info-wrapper">
                            @foreach ($facts as $fact)
                                <div class="single-info">
                                    <div class="icon"><i class="fa-light {{ $fact['icon'] }}" aria-hidden="true"></i></div>
                                    <div class="content">
                                        <span class="meta">{{ $fact['label'] }}</span>
                                        <p class="name h5">
                                            @if ($fact['href'])
                                                <a href="{{ $fact['href'] }}" target="_blank" rel="noopener">{{ $fact['value'] }}</a>
                                            @else
                                                {{ $fact['value'] }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="project-challenge-wrapper mt-60">
                        <div class="row align-items-center gy-5">
                            <div class="col-lg-6">
                                <div class="challenge-content-area">
                                    <h2 class="title">Un rendez-vous pour les PME</h2>
                                    @if ($featured->text)
                                        <p>{{ $featured->text }}</p>
                                    @endif
                                    <div class="challenge-wrapper">
                                        <div class="challenge-item">
                                            <div class="icon"><i class="fa-light fa-calendar-star" aria-hidden="true"></i></div>
                                            <div class="content">
                                                <h3 class="title">Les JNPPME</h3>
                                                <p>{{ config('fipme.network.activities.0.text') }}</p>
                                            </div>
                                        </div>
                                        @if ($document?->file_url)
                                            <div class="challenge-item">
                                                <div class="icon"><i class="fa-light fa-book-open" aria-hidden="true"></i></div>
                                                <div class="content">
                                                    <h3 class="title">Un document à télécharger</h3>
                                                    <p>{{ $document->title }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="challenge-thumb"><img src="{{ $images }}project/6.webp" width="1746" height="1022" alt="" loading="lazy"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if ($events->isNotEmpty())
        <section class="rts-why-choose-area rts-section-gapTop fipme-bg fipme-bg--tint">
            <div class="container">
                <div class="rts-why-choose-wrapper">
                    <div class="row justify-content-between gy-5">
                        <div class="col-lg-5">
                            <div class="why-choose-content-area">
                                <x-section-title eyebrow="Agenda" title="Nos autres rendez-vous">
                                    <p class="desc">Dates, lieux et thèmes de nos événements.</p>
                                </x-section-title>
                                <div class="fipme-actions">
                                    <a href="{{ route('gallery') }}" class="rts-btn btn-primary">Voir les photos <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <ol class="why-choose-item-wrapper">
                                @foreach ($events as $event)
                                    <li class="why-choose-item">
                                        <div class="icon"><i class="fa-light fa-calendar-star" aria-hidden="true"></i></div>
                                        <div class="content">
                                            <p class="fipme-period">{{ $event->period }}</p>
                                            <h3 class="title">{{ $event->title }}</h3>
                                            @if ($event->place)
                                                <p class="desc">{{ $event->place }}</p>
                                            @endif
                                            @if ($event->text)
                                                <p class="desc">{{ $event->text }}</p>
                                            @endif
                                            @if ($event->url)
                                                <a href="{{ $event->url }}" class="rts-btn text-btn" target="_blank" rel="noopener">Site officiel <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="horizontal-wrapper" aria-hidden="true">
                <p class="why-title rts-horizontal-anim" dir="ltr">Journées nationales des PME</p>
            </div>
        </section>
    @endif

    <section class="rts-service-area rts-section-gap">
        <div class="container">
            <x-section-title eyebrow="Toute l’année" title="Nos autres activités" variant="three" center />
            <div class="rts-service-wrapper-three">
                <div class="row g-4">
                    @foreach (array_slice(config('fipme.network.activities'), 1) as $activity)
                        <div class="col-xl-3 col-md-6">
                            <x-round-card :icon="$activity['icon']" :title="$activity['title']" :text="$activity['text']" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>
