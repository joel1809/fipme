@php($isFiltered = $search !== '' || $category || $withoutFile)

<x-admin.layout title="Documents" intro="Le contenu de la bibliothèque documentaire.">
    <x-slot:actions>
        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouveau document</a>
    </x-slot:actions>

    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.documents.index') }}" method="GET" role="search">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control form-control-sm ps-5" name="q" value="{{ $search }}" placeholder="Titre du document" aria-label="Rechercher dans les documents">
            </div>
            <x-admin.filter name="categorie" label="Toutes les catégories" :options="App\Enums\DocumentCategory::cases()" :selected="$category" />
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="sans-fichier" name="sans-fichier" value="1" @checked($withoutFile)>
                <label class="form-check-label small" for="sans-fichier">Sans fichier</label>
            </div>
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($isFiltered)
                <a class="small" href="{{ route('admin.documents.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($documents->isEmpty())
            <x-admin.empty-state icon="bi-file-earmark-text" title="Aucun document">{{ $isFiltered ? 'Aucun document ne correspond à ces filtres.' : 'Ajoutez le premier document de la bibliothèque.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Document</th>
                            <th scope="col">Catégorie</th>
                            <th scope="col">Année</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <a class="cell-main" href="{{ route('admin.documents.edit', $document) }}">{{ $document->title }}</a>
                                        <div class="cell-sub">{{ $document->path ? $document->fileType() : 'Sans fichier, affiché « Sur demande »' }}</div>
                                    </div>
                                </td>
                                <td>{{ $document->category->label() }}</td>
                                <td>{{ $document->year }}</td>
                                <td>
                                    <x-admin.row-actions :name="$document->title" :view="$document->file_url" view-label="Ouvrir le fichier" :edit="route('admin.documents.edit', $document)" :destroy="route('admin.documents.destroy', $document)" :confirm="'Le document « '.$document->title.' » sera supprimé définitivement.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $documents->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>
