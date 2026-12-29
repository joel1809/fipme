@php
    $uploads = config('fipme.site.uploads_url');
    [$openJobs, $pastJobs] = collect(config('fipme.library.jobs'))
        ->partition(fn (array $job): bool => \Illuminate\Support\Carbon::parse($job['date'])->gte(now()->subMonths(6)));
@endphp

<x-layout title="Offres d’emploi" description="Offres d’emploi et appels à candidatures relayés par la FIPME.">
    <x-page-header title="Offres d’emploi" intro="Offres et appels à candidatures relayés par la fédération." parent="Ressources" image="2" />

    <section class="rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper">
                        @foreach (['Offres en cours' => $openJobs, 'Offres passées' => $pastJobs] as $heading => $jobs)
                            @continue($jobs->isEmpty() && ! $loop->first)
                            <div class="fipme-group">
                                <h2 class="title">{{ $heading }}</h2>
                                @if ($jobs->isEmpty())
                                    <div class="fipme-empty">
                                        <p>Aucune offre n’est ouverte pour le moment. Vous recrutez ? Nous pouvons relayer votre annonce.</p>
                                        <a href="{{ route('contact.create') }}" class="rts-btn btn-primary">Proposer une offre</a>
                                    </div>
                                @else
                                    <div class="project-item-wrapper fipme-pairs">
                                        @foreach ($jobs as $job)
                                            <x-file-card
                                                icon="fa-briefcase"
                                                :title="$job['title']"
                                                :meta="$job['organization'].' – '.\Illuminate\Support\Carbon::parse($job['date'])->locale('fr')->isoFormat('D MMMM YYYY')"
                                                :href="$uploads.'/'.$job['path']"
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
