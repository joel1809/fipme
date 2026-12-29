@php
    $events = config('fipme.library.events');
    $next = array_shift($events);
    $images = asset('theme/assets/images').'/';
@endphp

<x-layout title="Nos événements" description="Les Journées Nationales Promotionnelles des PME et les autres rendez-vous de la FIPME.">
    <x-page-header title="Nos événements" intro="Les Journées Nationales Promotionnelles des PME et nos rendez-vous en région." parent="Actualités" parent-route="articles.index" image="6" />

    <section class="rts-project-details-area rts-section-gap">
        <div class="container">
            <div class="rts-project-details-wrapper">
                <div class="rts-project-info-area">
                    <div class="top-info-area">
                        <h2 class="title">{{ $next['title'] }}</h2>
                        @if ($next['url'])
                            <a href="{{ $next['url'] }}" class="rts-btn btn-primary" target="_blank" rel="noopener">Site officiel <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                        @endif
                    </div>
                    <div class="bottom-info-wrapper">
                        @foreach ([['fa-calendar-star', 'Édition', $next['date']], ['fa-location-dot', 'Lieu', $next['place']], ['fa-people-group', 'Organisateur', 'FIPME'], ['fa-book-open', 'Magazine', 'À télécharger']] as [$icon, $label, $value])
                            <div class="single-info">
                                <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                <div class="content">
                                    <span class="meta">{{ $label }}</span>
                                    <p class="name h5">
                                        @if ($loop->last)
                                            <a href="{{ config('fipme.site.uploads_url').'/'.config('fipme.library.magazine.path') }}" target="_blank" rel="noopener">{{ $value }}</a>
                                        @else
                                            {{ $value }}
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
                                <h2 class="title">Le grand rendez-vous des PME</h2>
                                <p>{{ $next['text'] }}</p>
                                <div class="challenge-wrapper">
                                    @foreach ([['fa-calendar-star', 'Un rendez-vous annuel', config('fipme.network.activities.0.text')], ['fa-book-open', 'Un magazine officiel', 'Programme, entretiens et dossiers de la 12e édition.']] as [$icon, $title, $text])
                                        <div class="challenge-item">
                                            <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                            <div class="content">
                                                <h3 class="title">{{ $title }}</h3>
                                                <p>{{ $text }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="challenge-thumb"><img src="{{ $images }}project/6.webp" width="1746" height="1022" alt="" loading="lazy"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-why-choose-area rts-section-gapTop fipme-bg fipme-bg--tint">
        <div class="container">
            <div class="rts-why-choose-wrapper">
                <div class="row justify-content-between gy-5">
                    <div class="col-lg-5">
                        <div class="why-choose-content-area">
                            <x-section-title eyebrow="JNPPME" title="Les éditions précédentes">
                                <p class="desc">Dates, lieux et thèmes des Journées Nationales Promotionnelles des PME.</p>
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
                                        <p class="fipme-period">{{ $event['date'] }}</p>
                                        <h3 class="title">{{ $event['title'] }}</h3>
                                        <p class="desc">{{ $event['place'] }}</p>
                                        @if ($event['text'])
                                            <p class="desc">{{ $event['text'] }}</p>
                                        @endif
                                        @if ($event['url'])
                                            <a href="{{ $event['url'] }}" class="rts-btn text-btn" target="_blank" rel="noopener">Site officiel <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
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
