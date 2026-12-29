@php($isFiltered = $search !== '' || $status)

<x-admin.layout title="Offres d’emploi" intro="Les offres et appels à candidatures relayés par la fédération.">
    <x-slot:actions>
        <a href="{{ route('admin.job-offers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouvelle offre</a>
    </x-slot:actions>

    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.job-offers.index') }}" method="GET" role="search">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control form-control-sm ps-5" name="q" value="{{ $search }}" placeholder="Poste ou organisation" aria-label="Rechercher dans les offres">
            </div>
            <x-admin.filter name="statut" label="Tous les états" :options="App\Enums\JobOfferStatus::cases()" :selected="$status" />
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($isFiltered)
                <a class="small" href="{{ route('admin.job-offers.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($offers->isEmpty())
            <x-admin.empty-state icon="bi-briefcase" title="Aucune offre">{{ $isFiltered ? 'Aucune offre ne correspond à ces filtres.' : 'Relayez la première offre d’emploi.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Offre</th>
                            <th scope="col">Publiée le</th>
                            <th scope="col">Date limite</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offers as $offer)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <a class="cell-main" href="{{ route('admin.job-offers.edit', $offer) }}">{{ $offer->title }}</a>
                                        <div class="cell-sub">{{ $offer->organization }}</div>
                                        <div class="d-sm-none mt-1"><x-admin.status :status="$offer->status()" /></div>
                                    </div>
                                </td>
                                <td>{{ $offer->published_date }}</td>
                                <td>{{ $offer->closing_date ?? 'Aucune' }}</td>
                                <td><x-admin.status :status="$offer->status()" /></td>
                                <td>
                                    <x-admin.row-actions :name="$offer->title" :view="$offer->file_url" view-label="Ouvrir le fichier" :edit="route('admin.job-offers.edit', $offer)" :destroy="route('admin.job-offers.destroy', $offer)" :confirm="'L’offre « '.$offer->title.' » sera supprimée définitivement.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $offers->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>
