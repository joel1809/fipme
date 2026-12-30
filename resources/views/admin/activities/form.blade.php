<x-admin.layout :title="$activity->exists ? 'Modifier l’activité' : 'Nouvelle activité'" parent="Activités" parent-route="admin.activities.index">
    {{-- Les icônes sont celles du site, absentes du thème de l’administration --}}
    <link rel="stylesheet" href="{{ asset('theme/assets/css/plugins/fontawesome-6.css') }}">

    <x-admin.form-errors />

    <form class="form-narrow" action="{{ $activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store') }}" method="POST">
        @csrf
        @if ($activity->exists)
            @method('PUT')
        @endif

        <section class="card card-pad">
            <x-admin.field name="title" label="Nom" :value="$activity->title" required maxlength="40" hint="Un ou deux mots de préférence, comme « Ateliers »." />
            <x-admin.field name="text" label="Texte" type="textarea" :value="$activity->text" required rows="3" maxlength="160" hint="Une phrase, 160 caractères au plus." />
            <x-admin.icon-field name="icon" label="Icône" :value="$activity->icon" :icons="$icons" />
            <x-admin.field name="is_visible" label="État" :value="(int) $activity->is_visible" :options="[1 => 'Affichée', 0 => 'Masquée']" required hint="Une activité masquée reste ici, mais n’apparaît plus sur le site." />
            <x-admin.form-actions :back="route('admin.activities.index')" />
        </section>
    </form>
</x-admin.layout>
