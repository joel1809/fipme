<x-admin.layout :title="$flash->exists ? 'Modifier le flash info' : 'Nouveau flash info'" parent="Flash infos" parent-route="admin.news-flashes.index">
    <x-admin.form-errors />

    <form class="form-narrow" action="{{ $flash->exists ? route('admin.news-flashes.update', $flash) : route('admin.news-flashes.store') }}" method="POST">
        @csrf
        @if ($flash->exists)
            @method('PUT')
        @endif

        <section class="card card-pad">
            <x-admin.field name="text" label="Message" :value="$flash->text" required maxlength="160" hint="Une phrase courte, 160 caractères au plus." />
            <x-admin.field name="url" label="Lien" type="url" :value="$flash->url" maxlength="255" placeholder="https://…" hint="Facultatif : la page à ouvrir quand on clique sur le message." />
            <div class="row gx-3">
                <div class="col-sm-6"><x-admin.field name="starts_on" label="Premier jour" type="date" :value="$flash->starts_on?->format('Y-m-d')" required hint="Une date à venir programme le message." /></div>
                <div class="col-sm-6"><x-admin.field name="ends_on" label="Dernier jour" type="date" :value="$flash->ends_on?->format('Y-m-d')" hint="Vide : le message reste en ligne." /></div>
            </div>
            <x-admin.form-actions :back="route('admin.news-flashes.index')" />
        </section>
    </form>
</x-admin.layout>
