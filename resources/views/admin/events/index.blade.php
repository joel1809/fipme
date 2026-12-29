@php($isFiltered = $search !== '')

<x-admin.layout title="Événements" intro="Les rendez-vous annoncés sur la page « Nos événements ».">
    <x-slot:actions>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouvel événement</a>
    </x-slot:actions>

    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.events.index') }}" method="GET" role="search">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control form-control-sm ps-5" name="q" value="{{ $search }}" placeholder="Nom, lieu ou texte" aria-label="Rechercher dans les événements">
            </div>
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($isFiltered)
                <a class="small" href="{{ route('admin.events.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($events->isEmpty())
            <x-admin.empty-state icon="bi-calendar-event" title="Aucun événement">{{ $isFiltered ? 'Aucun événement ne correspond à cette recherche.' : 'Annoncez le premier rendez-vous de la fédération.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Événement</th>
                            <th scope="col">Date</th>
                            <th scope="col">Lieu</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <a class="cell-main" href="{{ route('admin.events.edit', $event) }}">{{ $event->title }}</a>
                                        @if ($event->isUpcoming())
                                            <div class="mt-1"><span class="status status-success">À venir</span></div>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $event->period }}</td>
                                <td>{{ $event->place ?? 'À préciser' }}</td>
                                <td>
                                    <x-admin.row-actions :name="$event->title" :edit="route('admin.events.edit', $event)" :destroy="route('admin.events.destroy', $event)" :confirm="'L’événement « '.$event->title.' » sera supprimé définitivement.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $events->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>
