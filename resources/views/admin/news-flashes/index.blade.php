<x-admin.layout title="Flash infos" intro="Les messages qui défilent en haut du site. Quand aucun n’est en ligne, le titre du dernier article les remplace.">
    <x-slot:actions>
        <a href="{{ route('admin.news-flashes.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouveau flash info</a>
    </x-slot:actions>

    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.news-flashes.index') }}" method="GET">
            <x-admin.filter name="statut" label="Tous les états" :options="App\Enums\NewsFlashStatus::cases()" :selected="$status" />
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($status)
                <a class="small" href="{{ route('admin.news-flashes.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($flashes->isEmpty())
            <x-admin.empty-state icon="bi-megaphone" title="Aucun flash info">{{ $status ? 'Aucun flash info ne correspond à ce filtre.' : 'Écrivez le premier message à faire défiler en haut du site.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Message</th>
                            <th scope="col">Premier jour</th>
                            <th scope="col">Dernier jour</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($flashes as $flash)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <a class="cell-main" href="{{ route('admin.news-flashes.edit', $flash) }}">{{ $flash->text }}</a>
                                        <div class="d-sm-none mt-1"><x-admin.status :status="$flash->status()" /></div>
                                    </div>
                                </td>
                                <td>{{ $flash->first_day }}</td>
                                <td>{{ $flash->last_day ?? 'Aucun' }}</td>
                                <td><x-admin.status :status="$flash->status()" /></td>
                                <td>
                                    <x-admin.row-actions :name="$flash->text" :view="$flash->url" view-label="Ouvrir le lien" :edit="route('admin.news-flashes.edit', $flash)" :destroy="route('admin.news-flashes.destroy', $flash)" :confirm="'Le flash info « '.$flash->text.' » sera supprimé définitivement.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $flashes->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>
