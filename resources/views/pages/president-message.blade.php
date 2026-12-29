<x-layout title="Mot du président" description="L’essentiel du message du Dr Kanigui Ouattara, président du Conseil d’administration de la FIPME.">
    <x-page-header title="Mot du président" intro="L’essentiel du message adressé aux chefs d’entreprise." parent="La FIPME" image="2" />

    <section class="rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper fipme-prose">
                        <div class="thumbnail"><img src="{{ asset('theme/assets/images/services/12.webp') }}" width="856" height="350" alt="" loading="lazy"></div>
                        <h2>Mieux faire connaître la fédération</h2>
                        <p>Le président s’adresse aux dirigeants de PME, aux opérateurs économiques et aux partenaires au développement. Il présente ce site comme un outil pour suivre les actions de la FIPME et saisir les opportunités ouvertes aux entreprises.</p>
                        <h2>Une courroie de transmission entre l’État et les PME</h2>
                        <p>Présente sur tout le territoire, la fédération siège dans les instances de plus de 120 structures publiques, dont la CNPS, la CNAM et l’agence Côte d’Ivoire PME. Elle y porte les intérêts de ses membres et suit l’application des réformes.</p>
                        <h2>Cinq défis à relever ensemble</h2>
                        <ol class="project-item-wrapper fipme-pairs">
                            @foreach ([
                                ['fa-briefcase', 'Améliorer le climat des affaires'],
                                ['fa-coins', 'Élargir l’accès au financement'],
                                ['fa-truck', 'Renforcer le transport et la logistique'],
                                ['fa-wifi', 'Développer la connectivité numérique'],
                                ['fa-graduation-cap', 'Former aux compétences professionnelles'],
                            ] as [$icon, $challenge])
                                <li class="single-item">
                                    <span class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></span>
                                    <span class="content"><span class="title h5">{{ $challenge }}</span></span>
                                </li>
                            @endforeach
                        </ol>
                        <h2>Des actions concrètes</h2>
                        <p>Formation des PME membres, conventions avec des partenaires nationaux et internationaux, caravane destinée à 100 000 femmes entrepreneures, fonds de garantie avec le Fonds de Solidarité Africain : le président invite chaque entreprise à s’en saisir.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <x-page-sidebar title="La FIPME">
                        <x-president-widget role="Président du Conseil d’administration" :href="route('president.biography')" label="Sa biographie" />
                    </x-page-sidebar>
                </div>
            </div>
        </div>
    </section>
</x-layout>
