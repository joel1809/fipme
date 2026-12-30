@props(['socialLinks'])

@php($site = config('fipme.site'))

<footer class="rts-footer-area">
    <span class="heading-title" aria-hidden="true">Ensemble</span>
    <div class="container">
        <div class="footer-newsletter-area">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">
                    <div class="newsletter-content">
                        <h2 class="title rts-slide-anim">Rejoignez la première organisation patronale des PME ivoiriennes</h2>
                        <p class="desc">Associations, fédérations ou entreprises : votre demande d’adhésion se fait en ligne.</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="fipme-actions justify-content-lg-end">
                        <a href="{{ route('membership.companies') }}" class="rts-btn btn-primary fipme-btn-accent">Je suis une entreprise <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                        <a href="{{ route('membership.associations') }}" class="rts-btn fipme-btn-light">Je suis une association</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-widget-area">
            <div class="footer-widget-content">
                <x-logo />
                <p class="desc">{{ $site['slogan'] }}</p>
                <x-social-links class="social-list" :links="$socialLinks" icons-only />
            </div>
            <div class="single-widget">
                <h3 class="widget-title">La fédération</h3>
                <ul class="widget-list">
                    @foreach (['about' => 'Présentation', 'missions' => 'Nos missions', 'governance' => 'Gouvernance', 'commissions' => 'Nos commissions', 'representations' => 'Nos représentations'] as $route => $label)
                        <li><a href="{{ route($route) }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="single-widget">
                <h3 class="widget-title">Informations</h3>
                <ul class="widget-list">
                    @foreach (['articles.index' => 'Actualités', 'events' => 'Événements', 'videos' => 'Web TV', 'library' => 'Bibliothèque', 'jobs' => 'Offres d’emploi'] as $route => $label)
                        <li><a href="{{ route($route) }}"><i class="fa-light fa-arrow-right" aria-hidden="true"></i> {{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="single-widget">
                <h3 class="widget-title">Nous trouver</h3>
                <ul class="widget-info-list">
                    <li><span class="icon"><i class="fa-regular fa-phone-volume" aria-hidden="true"></i></span><a href="tel:{{ str_replace(' ', '', $site['contact']['phone']) }}">{{ $site['contact']['phone'] }}</a></li>
                    <li><span class="icon"><i class="fa-regular fa-envelope" aria-hidden="true"></i></span><a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a></li>
                    <li><span class="icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><span>{{ $site['contact']['hours'] }}</span></li>
                    <li><span class="icon"><i class="fa-regular fa-location-dot" aria-hidden="true"></i></span><span>{{ $site['contact']['address'] }}<br>{{ $site['contact']['postal_box'] }}</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-copyright-area">
            <div class="border-line"></div>
            <div class="copy-menu-area">
                <p class="copyright">© {{ now()->year }} {{ $site['name'] }}. Tous droits réservés.</p>
                <ul class="footer-condition">
                    <li><a href="{{ route('contact.create') }}">Contact</a></li>
                    <li><a href="{{ route('sitemap') }}">Plan du site</a></li>
                    <li><a href="{{ route('login') }}" rel="nofollow">Administration</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
