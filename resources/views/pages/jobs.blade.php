<x-layout title="Offres d’emploi" description="Offres d’emploi et appels à candidatures relayés par la FIPME.">
    <x-page-header title="Offres d’emploi" intro="Offres et appels à candidatures relayés par la fédération." parent="Ressources" image="2" />

    <section class="rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper">
                        @foreach (['Offres en cours' => $openOffers, 'Offres passées' => $closedOffers] as $heading => $offers)
                            @continue($offers->isEmpty() && ! $loop->first)
                            <div class="fipme-group">
                                <h2 class="title">{{ $heading }}</h2>
                                @if ($offers->isEmpty())
                                    <div class="fipme-empty">
                                        <p>Aucune offre n’est ouverte pour le moment. Vous recrutez ? Nous pouvons relayer votre annonce.</p>
                                        <a href="{{ route('contact.create') }}" class="rts-btn btn-primary">Proposer une offre</a>
                                    </div>
                                @else
                                    <div class="project-item-wrapper fipme-pairs">
                                        @foreach ($offers as $offer)
                                            <x-file-card
                                                icon="fa-briefcase"
                                                :title="$offer->title"
                                                :meta="$offer->organization.' – '.($offer->closing_date ? 'jusqu’au '.$offer->closing_date : $offer->published_date)"
                                                :href="$offer->file_url ?? route('contact.create')"
                                                label="Consulter"
                                            />
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4">
                    <x-page-sidebar title="Ressources" contact-title="Vous recrutez ? Nous relayons votre annonce" contact-label="Proposer une offre" />
                </div>
            </div>
        </div>
    </section>
</x-layout>
