<x-admin.layout title="Activités" intro="Les cartes « Nos activités » de l’accueil, dans leur ordre de passage. Les pages Nos missions et Nos événements les reprennent aussi.">
    <x-slot:actions>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouvelle activité</a>
    </x-slot:actions>

    {{-- Les icônes sont celles du site, absentes du thème de l’administration --}}
    <link rel="stylesheet" href="{{ asset('theme/assets/css/plugins/fontawesome-6.css') }}">

    <div class="card">
        @if ($activities->isEmpty())
            <x-admin.empty-state icon="bi-grid" title="Aucune activité">Ajoutez la première activité à présenter sur le site.</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Ordre</th>
                            <th scope="col">Activité</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr>
                                <td><x-admin.move-buttons :name="$activity->title" :action="route('admin.activities.move', $activity)" :position="$loop->iteration" :is-last="$loop->last" /></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="icon-thumb"><i class="fa-light {{ $activity->icon->value }}" aria-hidden="true"></i></span>
                                        <div class="cell-title">
                                            <a class="cell-main" href="{{ route('admin.activities.edit', $activity) }}">{{ $activity->title }}</a>
                                            <div class="cell-sub">{{ $activity->text }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="status {{ $activity->is_visible ? 'status-success' : 'status-muted' }}">{{ $activity->is_visible ? 'Affichée' : 'Masquée' }}</span></td>
                                <td>
                                    <x-admin.row-actions :name="$activity->title" :edit="route('admin.activities.edit', $activity)" :destroy="route('admin.activities.destroy', $activity)" :confirm="'L’activité « '.$activity->title.' » sera supprimée définitivement.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin.layout>
