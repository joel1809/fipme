@php
    $images = asset('theme/assets/images').'/';
    $network = config('fipme.network');
    $governance = config('fipme.governance');
    $library = config('fipme.library');
    $age = now()->year - config('fipme.site.founded_year');
    $film = 'https://www.youtube.com/watch?v=KIlFdERucg4';
    $slides = [
        ['image' => 'project/4.webp', 'subtitle' => 'JNPPME 2026', 'title' => 'Produire et transformer', 'highlight' => 'localement', 'text' => 'Les filières stratégiques de la souveraineté économique, au cœur de la 12e édition des journées nationales des PME.', 'label' => 'Découvrir l’événement', 'route' => 'events'],
        ['image' => 'project/6.webp', 'subtitle' => 'Au rendez-vous des champions', 'title' => 'De la PME au', 'highlight' => 'champion', 'text' => 'Gouvernance, capital humain et posture entrepreneuriale : la FIPME aide les entreprises à changer d’échelle.', 'label' => 'Voir nos missions', 'route' => 'missions'],
        ['image' => 'blog/20.webp', 'subtitle' => 'Accompagner les PME', 'title' => 'Financer ceux qui', 'highlight' => 'entreprennent', 'text' => 'Nous appuyons les politiques publiques pour faire des PME une vraie force du développement économique.', 'label' => 'Rejoindre la fédération', 'route' => 'membership.companies'],
    ];
    $aboutItems = [
        ['fa-handshake', 'Un dialogue permanent avec l’État', 'La fédération prend part aux décisions qui concernent les entreprises et suit l’application des réformes.'],
        ['fa-map-location-dot', 'Une présence dans toutes les régions', 'Des représentants relaient l’action de la fédération dans les villes et les régions du pays.'],
    ];
    $presidentFacts = [
        ['Son mandat', 'Il préside la FIPME depuis juin 2022. Les membres l’ont reconduit en juin 2026.', 'president.biography', 'Lire sa biographie'],
        ['Son parcours', 'Pharmacien et titulaire d’un MBA, il dirige aussi l’Union nationale des pharmaciens privés de Côte d’Ivoire.', 'president.biography', 'Lire sa biographie'],
        ['Son message', 'Climat des affaires, financement, logistique, numérique, compétences : cinq défis à relever avec les PME.', 'president.message', 'Lire son message'],
    ];
@endphp

<x-layout>
    <h1 class="visually-hidden">{{ config('fipme.site.legal_name') }}</h1>

    <section class="rts-banner-slider-area" aria-label="À la une">
        <div class="swiper-area">
            <div class="swiper banner-slider-active">
                <div class="swiper-wrapper">
                    @foreach ($slides as $slide)
                        <div class="swiper-slide">
                            <div class="rts-banner-bg fipme-banner" style="--bg: url('{{ $images.$slide['image'] }}')">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="rts-banner-content-wrappper">
                                                <p class="subtitle">{{ $slide['subtitle'] }}</p>
                                                <h2 class="title">{{ $slide['title'] }} <br><span class="ext">{{ $slide['highlight'] }}</span></h2>
                                                <p class="desc">{{ $slide['text'] }}</p>
                                                <div class="button-wrapper">
                                                    <a href="{{ route($slide['route']) }}" class="rts-btn btn-primary">{{ $slide['label'] }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="rts-banner-pagination"></div>
    </section>

    <section class="rts-about-area rts-section-gap">
        <div class="container">
            <div class="rts-about-wrapper">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-5">
                        <div class="about-image-area">
                            <img src="{{ $images }}about/01.webp" width="634" height="657" alt="" loading="lazy">
                            <div class="review-area">
                                <span class="icon"><i class="fa-light fa-award" aria-hidden="true"></i></span>
                                <div class="content">
                                    <span class="title">{{ $age }} ans</span>
                                    <p class="desc">au service des PME</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="about-content-area">
                            <span class="arrow-shape fipme-shape" style="--shape: url('{{ $images }}about/arrowing.svg')" aria-hidden="true"></span>
                            <x-section-title eyebrow="Depuis 1995" title="La première organisation patronale des PME ivoiriennes">
                                <p class="desc">Née de la volonté des entrepreneurs et à la demande de l’État, la FIPME est l’interlocuteur des petites et moyennes entreprises de Côte d’Ivoire. Cette confédération réunit des associations, des fédérations et des groupements de tous les secteurs.</p>
                            </x-section-title>
                            <div class="about-item-list">
                                @foreach ($aboutItems as [$icon, $title, $text])
                                    <div class="single-item">
                                        <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                        <div class="content">
                                            <h3 class="title">{{ $title }}</h3>
                                            <p class="desc">{{ $text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="about-button-area">
                                <a href="{{ route('about') }}" class="rts-btn btn-primary">Découvrir la FIPME <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ $film }}" class="rts-btn with-border popup-video">Voir le film <i class="fa-solid fa-play" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($featuredEvent)
        <section class="rts-section-gap fipme-bg fipme-bg--tint">
            <div class="container">
                <x-section-title eyebrow="Nos événements" :title="$featuredEvent->isUpcoming() ? 'Notre prochain rendez-vous' : 'Notre dernier rendez-vous'" variant="two" center />
                <article class="fipme-event">
                    <div class="fipme-event__content">
                        <p class="fipme-period">{{ $featuredEvent->period }}</p>
                        <h3 class="title h3">{{ $featuredEvent->title }}</h3>
                        @if ($featuredEvent->place)
                            <p class="fipme-event__place"><i class="fa-light fa-location-dot" aria-hidden="true"></i> {{ $featuredEvent->place }}</p>
                        @endif
                        @if ($featuredEvent->text)
                            <p class="desc">{{ $featuredEvent->text }}</p>
                        @endif
                        <div class="fipme-actions">
                            <a href="{{ route('events') }}" class="rts-btn btn-primary">Découvrir l’événement <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                            @if ($featuredEvent->url)
                                <a href="{{ $featuredEvent->url }}" class="rts-btn btn-primary-2" target="_blank" rel="noopener">Site officiel</a>
                            @endif
                        </div>
                    </div>
                    <x-event-countdown :event="$featuredEvent" />
                </article>
                @if ($otherEvents->isNotEmpty())
                    <ul class="fipme-event-list">
                        @foreach ($otherEvents as $event)
                            <li>
                                <p class="fipme-period">{{ $event->period }}</p>
                                <h3 class="title h5">{{ $event->title }}</h3>
                                @if ($event->place)
                                    <p class="desc">{{ $event->place }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-center mt-5"><a href="{{ route('events') }}" class="rts-btn btn-primary d-inline-block">Tous les événements <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a></p>
                @endif
            </div>
        </section>
    @endif

    <section class="rts-service-area about-bg-one rts-section-gap fipme-bg fipme-bg--dark" style="--bg: url('{{ $images }}services/04.webp')">
        <div class="container">
            <x-section-title eyebrow="Nos missions" title="Cinq missions au service des entreprises" variant="two" center light />
            <div class="rts-service-wrapper">
                <div class="row g-4 justify-content-center">
                    @foreach ($network['missions'] as $mission)
                        <div class="col-xl-4 col-md-6">
                            <x-service-card :icon="$mission['icon']" :title="$mission['title']" :text="$mission['text']" :number="$loop->iteration" :image="'services/'.['01', '02', '03', '08', '10'][$loop->index].'.webp'" :href="route('missions')" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-stats />

    <section class="rts-service-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ $images }}services/07.webp')">
        <div class="container">
            <x-section-title eyebrow="Nos activités" title="Des rendez-vous toute l’année" variant="three" center />
            <div class="rts-service-wrapper-four">
                <div class="swiper rts-service-active" dir="ltr">
                    <div class="swiper-wrapper">
                        @foreach ($network['activities'] as $activity)
                            <div class="swiper-slide">
                                <div class="single-item">
                                    <div class="icon"><i class="fa-light {{ $activity['icon'] }}" aria-hidden="true"></i></div>
                                    <div class="content">
                                        <h3 class="title">{{ $activity['title'] }}</h3>
                                        <p class="desc">{{ $activity['text'] }}</p>
                                        <a href="{{ route('events') }}" class="rts-btn text-btn">Voir l’agenda<span class="visually-hidden"> : {{ $activity['title'] }}</span> <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="rts-service-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-team-area team-bg rts-section-gapTop">
        <div class="container">
            <x-section-title eyebrow="Gouvernance" title="Le Conseil d’administration" center light />
            <div class="rts-team-wrapper">
                <div class="row g-4">
                    @foreach (array_slice($governance['board'], 0, 4) as $member)
                        <div class="col-lg-3 col-md-6">
                            <x-person-card :name="$member['name']" :role="$member['role']" :href="route($loop->first ? 'president.biography' : 'governance')" :label="$loop->first ? 'Sa biographie' : 'Voir le conseil'" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="rts-cta-area" aria-label="Film bilan de la fédération">
        <div class="container">
            <div class="cta-wrapper-area">
                <div class="video-image">
                    <img src="{{ $images }}cta/01.webp" width="1320" height="663" alt="" loading="lazy">
                    <div class="horizontal-wrappers" aria-hidden="true">
                        <p class="video-title rts-horizontal-anim" dir="ltr">La FIPME en images</p>
                    </div>
                </div>
                <a href="{{ $film }}" class="cta-btn popup-video">
                    <span class="des">Voir le film bilan</span>
                    <span class="icon"><i class="fa-solid fa-circle-play" aria-hidden="true"></i></span>
                </a>
                <span class="star-shape fipme-shape" style="--shape: url('{{ $images }}cta/star-shape.svg')" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    <section class="rts-why-choose-area rts-section-gap">
        <div class="container">
            <div class="rts-why-choose-wrapper-two">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6">
                        <div class="why-choose-content-area">
                            <x-section-title eyebrow="Pourquoi nous rejoindre" title="Ensemble, les PME pèsent dans les décisions">
                                <p class="desc">Adhérer à la FIPME, c’est rompre l’isolement du dirigeant et parler d’une seule voix aux pouvoirs publics.</p>
                            </x-section-title>
                            <ul class="why-choose-list">
                                @foreach (['Une voix auprès de l’État', 'Des formations pour les dirigeants', 'Un appui à l’accès au financement', 'Un réseau national de professionnels'] as $reason)
                                    <li><i class="fa-regular fa-check" aria-hidden="true"></i><span>{{ $reason }}</span></li>
                                @endforeach
                            </ul>
                            <a href="{{ route('membership.companies') }}" class="rts-btn btn-primary fipme-btn-accent">Adhérer à la FIPME <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="why-choose-image-area fipme-duo">
                            <img src="{{ $images }}blog/28.webp" alt="" loading="lazy">
                            <img src="{{ $images }}faq/1.webp" alt="" loading="lazy">
                            <div class="counter-growth">
                                <p class="count-title h2"><span class="counter">{{ config('fipme.site.stats.2.value') }}</span></p>
                                <p class="desc">organisations réunies</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-testimonial-area rts-section-gapBottom fipme-bg fipme-bg--tint">
        <div class="shape-area" aria-hidden="true">
            <span class="shape-one fipme-shape" style="--shape: url('{{ $images }}testimonial/shape-1.svg')"></span>
            <span class="shape-two fipme-shape" style="--shape: url('{{ $images }}testimonial/shape-2.svg')"></span>
        </div>
        <div class="section-title overflow-hidden" aria-hidden="true">
            <p class="water-mark rts-horizontal-anim" dir="ltr">{{ config('fipme.site.slogan') }}</p>
        </div>
        <div class="container">
            <div class="rts-testmonial-wrappers">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-5">
                        <div class="rts-testimonial-content-area">
                            <x-section-title class="rts-section-section-title" eyebrow="Le président" title="Un entrepreneur à la tête de la fédération" variant="three">
                                <p class="desc">Le Dr Kanigui Ouattara conduit la fédération avec un Conseil d’administration élu par les organisations membres.</p>
                            </x-section-title>
                            <div class="fipme-actions">
                                <a href="{{ route('president.message') }}" class="rts-btn btn-primary">Son message <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                <a href="{{ route('presidents') }}" class="rts-btn btn-primary-2">Ses prédécesseurs</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <div class="rts-testimonial-slide-area">
                            <div class="swiper rts-testimonial-active" dir="ltr">
                                <div class="swiper-wrapper">
                                    @foreach ($presidentFacts as [$heading, $text, $route, $label])
                                        <div class="swiper-slide">
                                            <div class="single-testimonial-item">
                                                <div class="testimonial-inner">
                                                    <div class="thumb"><x-avatar name="Dr Kanigui M.H. Ouattara" /></div>
                                                    <h3 class="title h4">Dr Kanigui M.H. Ouattara</h3>
                                                    <span class="designation">{{ $heading }}</span>
                                                    <p class="desc">{{ $text }}</p>
                                                    <a href="{{ route($route) }}" class="rts-btn text-btn">{{ $label }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="testi-navigation">
                                <button type="button" class="testi-btn rts-testimonial-prev" aria-label="Précédent"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i></button>
                                <button type="button" class="testi-btn rts-testimonial-next" aria-label="Suivant"><i class="fa-regular fa-arrow-right" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($publication?->file_url)
        <section class="rts-section-gapTop" aria-label="Dernière publication">
            <div class="container">
                <x-cta-strip class="rts-cta-inner" :title="$publication->title" icon="fa-book-open" info="Publication de la FIPME" :value="$publication->year" :href="$publication->file_url" :label="'Télécharger ('.$publication->fileType().')'" external />
            </div>
        </section>
    @endif

    <section @class(['rts-project-area rts-section-gap fipme-bg fipme-bg--dark', 'fipme-under-cta' => $publication?->file_url]) style="--bg: url('{{ $images }}project/bg.webp')">
        <div class="container">
            <div class="rts-section-title-area">
                <x-section-title eyebrow="Web TV" title="La fédération en action" light />
                <div class="rts-project-btn">
                    <button type="button" class="project-btn rts-project-prev" aria-label="Vidéos précédentes"><i class="fa-regular fa-arrow-left" aria-hidden="true"></i></button>
                    <button type="button" class="project-btn rts-project-next" aria-label="Vidéos suivantes"><i class="fa-regular fa-arrow-right" aria-hidden="true"></i></button>
                </div>
            </div>
            <div class="rts-project-wrapper">
                <div class="swiper rts-project-active" dir="ltr">
                    <div class="swiper-wrapper">
                        @foreach (array_slice($library['videos'], 0, 6) as $video)
                            <div class="swiper-slide"><x-video-card :video="$video" /></div>
                        @endforeach
                    </div>
                </div>
            </div>
            <p class="text-center mt-5"><a href="{{ route('videos') }}" class="rts-btn btn-primary d-inline-block">Toutes les vidéos <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a></p>
        </div>
    </section>

    <section class="rts-blog-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ $images }}blog/bg-1.webp')">
        <div class="container">
            <x-section-title eyebrow="Actualités" title="Dernières nouvelles de la fédération" variant="two" center />
            <div class="rts-blog-wrapper">
                <div class="row g-4">
                    @forelse ($articles as $article)
                        <div @class(['col-lg-4 col-md-6', 'd-none d-md-block' => $loop->index >= 3])>
                            <x-article-card :article="$article" variant="home" />
                        </div>
                    @empty
                        <p class="text-center">Les actualités arrivent bientôt.</p>
                    @endforelse
                </div>
            </div>
            <p class="text-center mt-5"><a href="{{ route('articles.index') }}" class="rts-btn btn-primary d-inline-block">Toutes les actualités <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a></p>
        </div>
    </section>

    <section class="rts-brand-area py-60 fipme-bg fipme-bg--solid" style="--bg: url('{{ $images }}brand/bg.webp')">
        <div class="container">
            <div class="rts-brand-wrapper">
                <h2 class="desc">Ils avancent avec la FIPME</h2>
                <div class="swiper rts-brand-slider" dir="ltr">
                    <div class="swiper-wrapper">
                        @foreach (array_slice($network['members'], 0, 12) as $member)
                            <div class="swiper-slide">
                                <a class="brand-item" href="{{ route('members') }}" title="{{ $member['name'] }}">{{ $member['acronym'] }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
