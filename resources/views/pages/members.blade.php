@php($members = config('fipme.network.members'))

<x-layout title="Organisations membres" description="La liste des associations, fédérations et syndicats membres de la FIPME.">
    <x-page-header title="Organisations membres" intro="Associations, fédérations, syndicats et réseaux professionnels réunis au sein de la FIPME." parent="Réseau" image="1" />

    <section class="rts-contact-info-area rts-section-gap" aria-label="Liste des organisations">
        <div class="container">
            <div class="fipme-toolbar rts-blog-sidebar-wrapper">
                <div class="single-widget" data-live-filter="#membres">
                    <label for="filtre">Rechercher une organisation</label>
                    <div class="search-widget">
                        <input type="search" id="filtre" placeholder="Ex. : UNPPCI, transport, boulangers…" autocomplete="off">
                        <span class="search-mark" aria-hidden="true"><i class="fa-regular fa-magnifying-glass"></i></span>
                    </div>
                    <p class="fipme-count" role="status" data-filter-count></p>
                </div>
            </div>
            <div id="membres">
                <ul class="row g-4" data-filter-group>
                    @foreach ($members as $member)
                        <li class="col-xl-4 col-md-6" data-filter-item>
                            <div class="contact-info-item">
                                <div class="icon"><i class="fa-light fa-building" aria-hidden="true"></i></div>
                                <div class="content">
                                    <span>{{ $member['acronym'] }}</span>
                                    <h2 class="h4">{{ $member['name'] }}</h2>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <p class="fipme-empty" data-filter-empty hidden>Aucune organisation ne correspond à cette recherche.</p>
        </div>
    </section>

    <x-cta-banner eyebrow="Adhérer" title="Donnez plus de poids à votre association" :href="route('membership.associations')" label="Faire adhérer mon association" />
</x-layout>
