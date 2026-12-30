@props(['socialLinks'])

@php
    $site = config('fipme.site');
    $phoneLink = 'tel:'.str_replace(' ', '', $site['contact']['phone']);
@endphp

<header class="rts-header-area header-one rts-sticky-header">
    <div @class(['header-top-area', 'header-top-area--flash' => $newsFlashes->isNotEmpty()])>
        <div class="container">
            <div class="header-top-wrapper">
                @if ($newsFlashes->isNotEmpty())
                    <x-flash-news :flashes="$newsFlashes" />
                @else
                    <p class="top-desc">{{ $site['slogan'] }}</p>
                @endif
                <x-social-links class="top-social" :links="$socialLinks" icons-only />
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
    @if ($socialLinks)
        <div class="single">
            <h2 class="title h4">Nous suivre</h2>
            <x-social-links class="fipme-social" :links="$socialLinks" icons-only />
        </div>
    @endif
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
