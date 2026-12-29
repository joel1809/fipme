@php($isFiltered = $search !== '' || $category || $status || $withoutBody)

<x-admin.layout title="Articles" intro="Les actualités du site, brouillons compris.">
    <div class="card">
        <form class="table-toolbar" action="{{ route('admin.articles.index') }}" method="GET" role="search">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control form-control-sm ps-5" name="q" value="{{ $search }}" placeholder="Titre ou texte" aria-label="Rechercher dans les articles">
            </div>
            <x-admin.filter name="statut" label="Tous les états" :options="App\Enums\ArticleStatus::cases()" :selected="$status" />
            <x-admin.filter name="categorie" label="Toutes les rubriques" :options="App\Enums\ArticleCategory::cases()" :selected="$category" />
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="sans-texte" name="sans-texte" value="1" @checked($withoutBody)>
                <label class="form-check-label small" for="sans-texte">Sans texte</label>
            </div>
            <button type="submit" class="btn btn-outline-primary btn-sm">Filtrer</button>
            @if ($isFiltered)
                <a class="small" href="{{ route('admin.articles.index') }}">Tout afficher</a>
            @endif
        </form>

        @if ($articles->isEmpty())
            <x-admin.empty-state icon="bi-search" title="Aucun article">{{ $isFiltered ? 'Aucun article ne correspond à ces filtres.' : 'Écrivez le premier article du site.' }}</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Article</th>
                            <th scope="col">Rubrique</th>
                            <th scope="col">Date</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <x-admin.article-thumb :article="$article" />
                                        <div class="article-title">
                                            <a class="cell-main" href="{{ route('admin.articles.edit', $article) }}">{{ $article->title }}</a>
                                            @unless ($article->body)
                                                <div class="cell-sub">Sans texte, résumé seul</div>
                                            @endunless
                                            <div class="d-sm-none mt-1"><x-admin.status :status="$article->status()" /></div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $article->category->label() }}</td>
                                <td>{{ $article->published_date ?? 'Sans date' }}</td>
                                <td><x-admin.status :status="$article->status()" /></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('articles.show', $article) }}" target="_blank" rel="noopener" aria-label="Voir « {{ $article->title }} » sur le site" title="Voir sur le site"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.articles.edit', $article) }}" aria-label="Modifier « {{ $article->title }} »" title="Modifier"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                        <x-admin.delete-button compact :action="route('admin.articles.destroy', $article)" :label="'Supprimer « '.$article->title.' »'" :confirm="'L’article « '.$article->title.' » sera supprimé définitivement.'" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $articles->links('components.admin.pagination') }}
        @endif
    </div>
</x-admin.layout>
