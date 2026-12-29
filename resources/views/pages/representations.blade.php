@php($network = config('fipme.network'))

<x-layout title="Nos représentations" description="Trouvez le représentant de la FIPME dans votre ville ou votre région.">
    <x-page-header title="Nos représentations" intro="Trouvez votre interlocuteur FIPME, partout en Côte d’Ivoire." parent="Réseau" image="7" />

    <section class="rts-contact-info-area rts-section-gap" aria-label="Annuaire des représentants">
        <div class="container">
            <div class="fipme-toolbar rts-blog-sidebar-wrapper">
                <div class="single-widget" data-live-filter="#annuaire">
                    <label for="filtre">Rechercher une ville, un nom ou une organisation</label>
                    <div class="search-widget">
                        <input type="search" id="filtre" placeholder="Ex. : Bouaké, UNPPCI…" autocomplete="off">
                        <span class="search-mark" aria-hidden="true"><i class="fa-regular fa-magnifying-glass"></i></span>
                    </div>
                    <p class="fipme-count" role="status" data-filter-count></p>
                </div>
            </div>

            <div id="annuaire">
                @foreach (['Représentations régionales' => $network['representatives'], 'Délégations nationales' => $network['delegates']] as $heading => $people)
                    <div class="fipme-group" data-filter-group>
                        <h2 class="title">{{ $heading }}</h2>
                        <ul class="row g-4">
                            @foreach ($people as $person)
                                <li class="col-xl-4 col-md-6" data-filter-item>
                                    <div class="contact-info-item">
                                        <div class="icon"><i class="fa-light fa-location-dot" aria-hidden="true"></i></div>
                                        <div class="content">
                                            <span>{{ $person['city'] }}</span>
                                            <h3 class="h4">{{ $person['name'] }}</h3>
                                            <p>{{ $person['organization'] }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <p class="fipme-empty" data-filter-empty hidden>Aucun représentant trouvé. <a href="{{ route('contact.create') }}">Contactez le siège</a>, nous vous orienterons.</p>
        </div>
    </section>
</x-layout>
