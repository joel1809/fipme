@php
    $board = config('fipme.governance.board');
    $groups = [
        ['Présidence', 'Le président', array_slice($board, 0, 1)],
        ['Vice-présidence', 'Les vice-présidents', array_slice($board, 1, 3)],
        ['Conseil', 'Les administrateurs', array_slice($board, 4)],
    ];
@endphp

<x-layout title="Gouvernance" description="Le Conseil d’administration de la FIPME : président, vice-présidents et administrateurs.">
    <x-page-header title="Gouvernance" intro="Le Conseil d’administration élu par les membres de la fédération." parent="La FIPME" image="5" />

    <section class="rts-team-area rts-section-gap" aria-label="Conseil d’administration">
        <div class="container">
            @foreach ($groups as [$eyebrow, $heading, $members])
                <x-section-title :$eyebrow :title="$heading" variant="two" center />
                <div class="rts-team-wrapper team-inner">
                    <div class="row g-4 justify-content-center">
                        @foreach ($members as $member)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <x-person-card :name="$member['name']" :role="$member['role']" :href="$loop->parent->first ? route('president.biography') : null" label="Sa biographie" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-cta-banner eyebrow="Commissions" title="Huit commissions préparent les positions du Conseil" :href="route('commissions')" label="Voir les commissions" />
</x-layout>
