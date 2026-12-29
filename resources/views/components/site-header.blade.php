@php
    $site = config('fipme.site');
    $phoneLink = 'tel:'.str_replace(' ', '', $site['contact']['phone']);
@endphp

@if (request()->routeIs('home'))
    <header class="rts-header-area header-one rts-sticky-header">
        <div class="header-top-area">
            <div class="container">
                <div class="header-top-wrapper">
                    @if ($latestArticle)
                        <p class="top-desc">
                            <span class="flash-label">Infos flash</span>
                            <a href="{{ route('articles.show', $latestArticle) }}">{{ $latestArticle->title }}</a>
                        </p>
                    @else
                        <p class="top-desc">{{ $site['slogan'] }}</p>
                    @endif
                    <x-social-links class="top-social" icons-only />
                </div>
            </div>
        </div>

        <div class="header-middle-area">
            <div class="container">
                <div class="header-middle-wrapper">
                    <div class="logo-area"><x-logo /></div>
                    <div class="info-area">
                        <div class="info-wrapper d-none d-xl-flex">
                            <div class="info-item">
                                <div class="icon"><i class="fa-light fa-phone" aria-hidden="true"></i></div>
                                <div class="content">
                                    <p class="desc">Nous appeler</p>
                                    <a href="{{ $phoneLink }}">{{ $site['contact']['phone'] }}</a>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="icon"><i class="fa-light fa-envelope" aria-hidden="true"></i></div>
                                <div class="content">
                                    <p class="desc">Nous écrire</p>
                                    <a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('membership.companies') }}" class="rts-btn btn-primary fipme-btn-accent d-none d-md-block">Adhérer à la FIPME <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-main-area">
            <div class="container">
                <div class="header-main-wrapper">
                    <div class="left-area">
                        <div class="logo-area"><x-logo light /></div>
                        <div class="rts-nav-area"><x-main-nav /></div>
                    </div>
                    <div class="right-area">
                        <button type="button" class="search-icon" aria-label="Rechercher une actualité"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
                        <button type="button" class="menu-toggle" aria-label="Ouvrir le menu"><span></span><span></span></button>
                    </div>
                </div>
            </div>
        </div>
    </header>
@else
    <header class="rts-header-inner-area rts-sticky-header">
        <div class="header-top-inner-area">
            <x-social-links class="top-social" />
            <div class="info-area">
                <a href="{{ $phoneLink }}"><i class="fa-light fa-phone" aria-hidden="true"></i> {{ $site['contact']['phone'] }}</a>
                <a href="mailto:{{ $site['contact']['email'] }}"><i class="fa-light fa-envelope" aria-hidden="true"></i> {{ $site['contact']['email'] }}</a>
                <a href="{{ route('contact.create') }}"><i class="fa-light fa-location-dot" aria-hidden="true"></i> {{ $site['contact']['address'] }}</a>
            </div>
        </div>
        <div class="header-main-inner-area">
            <x-logo />
            <div class="rts-nav-btn-area">
                <div class="rts-nav-area"><x-main-nav /></div>
                <div class="rts-btn-area">
                    <a href="{{ route('membership.companies') }}" class="rts-btn btn-primary fipme-btn-accent">Adhérer à la FIPME <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                    <button type="button" class="search-icon" aria-label="Rechercher une actualité"><i class="fa-light fa-magnifying-glass" aria-hidden="true"></i></button>
                    <div class="rts-menu-toggles">
                        <button type="button" class="menu-toggle" aria-label="Ouvrir le menu"><span></span><span></span></button>
                    </div>
                </div>
            </div>
        </div>
    </header>
@endif

<div class="rts-offcanvas-area">
    <div class="offcanvas-top-area">
        <button type="button" class="offcanvas-close-btn" aria-label="Fermer le menu"><i class="fa-light fa-times" aria-hidden="true"></i></button>
        <x-logo />
        <p class="desc">{{ $site['description'] }}</p>
    </div>
    <div class="rts-offcanvas-menu d-block d-xl-none"><nav aria-label="Navigation mobile"></nav></div>
    <div class="single">
        <h2 class="title h4">Nous contacter</h2>
        <ul class="contact-info-list">
            <li><i class="fa-regular fa-phone" aria-hidden="true"></i><a href="{{ $phoneLink }}">{{ $site['contact']['phone'] }}</a></li>
            <li><i class="fa-light fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a></li>
            <li><i class="fa-light fa-location-dot" aria-hidden="true"></i><a href="{{ route('contact.create') }}">{{ $site['contact']['address'] }}</a></li>
        </ul>
    </div>
    <div class="single">
        <h2 class="title h4">Nous suivre</h2>
        <x-social-links class="fipme-social" icons-only />
    </div>
</div>
<div class="rts-offcanvas-overlay"></div>

<div class="rts-search-modal">
    <button type="button" class="close-btn" aria-label="Fermer la recherche"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <form class="search-wrapper" action="{{ route('articles.index') }}" method="GET" role="search">
        <label class="visually-hidden" for="recherche-globale">Rechercher dans les actualités</label>
        <input type="search" id="recherche-globale" name="q" placeholder="Rechercher une actualité…" class="search-input">
        <button type="submit" class="search-icons" aria-label="Lancer la recherche"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
    </form>
</div>
