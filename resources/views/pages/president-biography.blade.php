@php
    $facts = [
        ['fa-calendar-check', 'Président depuis', '28 juin 2022'],
        ['fa-rotate', 'Reconduit en', 'Juin 2026'],
        ['fa-mortar-pestle', 'Profession', 'Pharmacien'],
        ['fa-location-dot', 'Officine', 'Port-Bouët'],
    ];
    $sections = [
        'À la FIPME' => [
            'Président du Conseil d’administration depuis le 28 juin 2022, reconduit en juin 2026',
            'Membre du Conseil depuis 2018, comme administrateur puis vice-président',
            'Ancien président de la commission Mobilisation des ressources et financement',
        ],
        'Formation' => [
            'Doctorat d’État en pharmacie, Université d’Abidjan (1998)',
            'MBA, Groupe Écoles des Hautes Études Commerciales de Cocody (2012)',
            'Certificat en management des marchés de santé, Université d’Édimbourg',
            'Accréditation de spécialiste en passation des marchés, SETYM International et ESG UQAM',
            'Advanced Management Program, MDE Business School et IESE (promotion 2022)',
        ],
        'Autres responsabilités' => [
            'Manager général de la Pharmacie Atlantique, à Port-Bouët',
            'Président de l’Union nationale des pharmaciens privés de Côte d’Ivoire (UNPPCI)',
            'Président du Conseil d’administration de GIEPHARM',
            'Ancien président de l’intersyndicale des pharmaciens d’Afrique (ISPHARMA)',
        ],
        'Distinctions' => [
            'Officier de l’Ordre national de Côte d’Ivoire',
            'Chevalier de l’Ordre de la santé publique',
            'Médaille d’honneur du travail',
        ],
    ];
@endphp

<x-layout title="Dr Kanigui M.H. Ouattara" description="Parcours du Dr Kanigui Ouattara, président du Conseil d’administration de la FIPME depuis 2022.">
    <x-page-header title="Dr Kanigui M.H. Ouattara" intro="Président du Conseil d’administration de la FIPME." parent="Gouvernance" parent-route="governance" image="5" />

    <section class="rts-project-details-area rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="rts-project-details-wrapper pe-0">
                <div class="rts-project-info-area">
                    <div class="top-info-area">
                        <h2 class="title">Repères</h2>
                    </div>
                    <div class="bottom-info-wrapper">
                        @foreach ($facts as [$icon, $label, $value])
                            <div class="single-info">
                                <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                <div class="content">
                                    <span class="meta">{{ $label }}</span>
                                    <p class="name h5">{{ $value }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row gy-5 mt-4">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper fipme-prose">
                        @foreach ($sections as $heading => $items)
                            <h2>{{ $heading }}</h2>
                            <ul class="details-list">
                                @foreach ($items as $item)
                                    <li><i class="fa-regular fa-circle-check" aria-hidden="true"></i> <span>{{ $item }}</span></li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4">
                    <x-page-sidebar title="La FIPME">
                        <x-president-widget role="Pharmacien et dirigeant" :href="route('president.message')" label="Lire son message" />
                    </x-page-sidebar>
                </div>
            </div>
        </div>
    </section>
</x-layout>
