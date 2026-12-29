<x-admin.layout :title="$offer->exists ? 'Modifier l’offre' : 'Nouvelle offre'" parent="Offres d’emploi" parent-route="admin.job-offers.index">
    <x-admin.form-errors file="le fichier" />

    <form class="form-narrow" action="{{ $offer->exists ? route('admin.job-offers.update', $offer) : route('admin.job-offers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($offer->exists)
            @method('PUT')
        @endif

        <section class="card card-pad mb-3">
            <h2 class="form-section-title mb-3">L’offre</h2>
            <x-admin.field name="title" label="Poste ou objet" :value="$offer->title" required maxlength="200" />
            <x-admin.field name="organization" label="Organisation qui recrute" :value="$offer->organization" required maxlength="160" />
            <div class="row gx-3">
                <div class="col-sm-6"><x-admin.field name="published_on" label="Date de publication" type="date" :value="$offer->published_on?->format('Y-m-d')" required hint="Une date à venir programme l’offre." /></div>
                <div class="col-sm-6"><x-admin.field name="closes_on" label="Date limite de candidature" type="date" :value="$offer->closes_on?->format('Y-m-d')" :hint="'Vide : l’offre reste ouverte '.App\Models\JobOffer::MONTHS_WITHOUT_DEADLINE.' mois.'" /></div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="form-section-title mb-3">Le fichier</h2>
            <x-admin.file-field :label="$offer->exists ? 'Remplacer le fichier' : 'Fichier de l’offre'" :url="$offer->file_url" :required="! $offer->exists" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" hint="PDF, Word, JPG ou PNG." />
            <x-admin.form-actions :back="route('admin.job-offers.index')" />
        </section>
    </form>
</x-admin.layout>
