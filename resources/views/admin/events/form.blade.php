<x-admin.layout :title="$event->exists ? 'Modifier l’événement' : 'Nouvel événement'" parent="Événements" parent-route="admin.events.index">
    <x-admin.form-errors />

    <form class="form-narrow" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST">
        @csrf
        @if ($event->exists)
            @method('PUT')
        @endif

        <section class="card card-pad mb-3">
            <h2 class="form-section-title mb-3">L’événement</h2>
            <x-admin.field name="title" label="Nom" :value="$event->title" required maxlength="160" />
            <x-admin.field name="place" label="Lieu" :value="$event->place" maxlength="160" />
            <x-admin.field name="text" label="Présentation" type="textarea" :value="$event->text" rows="3" maxlength="500" hint="Le thème ou le programme, en quelques phrases." />
        </section>

        <section class="card card-pad mb-3">
            <h2 class="form-section-title">Dates</h2>
            <p class="form-section-desc">Le prochain événement est mis en avant sur la page.</p>
            <div class="row gx-3">
                <div class="col-sm-6"><x-admin.field name="starts_on" label="Premier jour" type="date" :value="$event->starts_on?->format('Y-m-d')" /></div>
                <div class="col-sm-6"><x-admin.field name="ends_on" label="Dernier jour" type="date" :value="$event->ends_on?->format('Y-m-d')" hint="Vide si l’événement dure un jour." /></div>
                <div class="col-sm-6"><x-admin.field name="year" label="Année seule" type="number" :value="$event->starts_on ? null : $event->year" min="1995" max="2099" hint="Si les jours ne sont pas encore connus." /></div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="form-section-title mb-3">Pour en savoir plus</h2>
            <x-admin.field name="url" label="Site officiel" type="url" :value="$event->url" maxlength="255" placeholder="https://" />
            <x-admin.field name="document_id" label="Document à télécharger" :value="$event->document_id" :options="$documents" placeholder="Aucun" hint="Programme, magazine… Ajoutez-le d’abord dans Documents." />
            <x-admin.form-actions :back="route('admin.events.index')" />
        </section>
    </form>
</x-admin.layout>
