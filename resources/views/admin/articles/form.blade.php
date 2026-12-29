@php($isNew = ! $article->exists)
@php($status = $article->status() === App\Enums\ArticleStatus::Draft ? 'brouillon' : 'publie')

<x-admin.layout :title="$isNew ? 'Nouvel article' : 'Modifier l’article'" parent="Articles" parent-route="admin.articles.index">
    @unless ($isNew)
        <x-slot:actions>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('articles.show', $article) }}" target="_blank" rel="noopener"><i class="bi bi-eye me-1" aria-hidden="true"></i>{{ $article->isPublished() ? 'Voir sur le site' : 'Aperçu' }}</a>
            <x-admin.delete-button :action="route('admin.articles.destroy', $article)" label="Supprimer" :confirm="'L’article « '.$article->title.' » sera supprimé définitivement.'" />
        </x-slot:actions>
    @endunless

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">L’article n’est pas enregistré. Corrigez les champs signalés{{ $errors->has('image') ? '' : ', puis choisissez de nouveau l’image si vous en aviez ajouté une' }}.</div>
    @endif

    <form action="{{ $isNew ? route('admin.articles.store') : route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @unless ($isNew)
            @method('PUT')
        @endunless

        <div class="row g-3">
            <div class="col-lg-8">
                <section class="card card-pad mb-3">
                    <h2 class="form-section-title mb-3">Contenu</h2>
                    <x-admin.field name="title" label="Titre" :value="$article->title" required maxlength="200" />
                    <x-admin.field name="excerpt" label="Résumé" type="textarea" :value="$article->excerpt" required rows="3" maxlength="300" hint="Affiché dans les listes d’actualités et en tête de l’article. 300 caractères au plus." />
                    <x-admin.field name="body" label="Texte de l’article" type="textarea" :value="$article->body" rows="14" data-editor :hint="$article->isOnFormerSiteOnly() ? 'Sans texte, la page affiche le résumé et un lien vers l’ancien site.' : 'Nécessaire pour publier.'" />
                </section>
            </div>

            <div class="col-lg-4">
                <section class="card card-pad mb-3">
                    <h2 class="form-section-title mb-3">Publication</h2>
                    <x-admin.field name="status" label="État" :value="$status" :options="[App\Enums\ArticleStatus::Draft, App\Enums\ArticleStatus::Published]" required hint="Un brouillon n’est visible que des administrateurs." />
                    <x-admin.field name="published_at" label="Date de publication" type="datetime-local" :value="$article->published_at?->format('Y-m-d\TH:i')" hint="Vide : maintenant. Une date à venir programme la publication." />
                    <x-admin.field name="category" label="Rubrique" :value="$article->category?->value" :options="App\Enums\ArticleCategory::cases()" placeholder="Choisir…" required />
                    <x-admin.field name="slug" label="Adresse de la page" :value="$article->slug" maxlength="200" :hint="$isNew ? 'Vide : créée à partir du titre.' : 'La changer casse les liens déjà partagés.'" />
                </section>

                <section class="card card-pad mb-3">
                    <h2 class="form-section-title mb-3">Image</h2>
                    <div class="image-preview" id="imagePreview" @if (! $article->image_url) hidden @endif><img src="{{ $article->image_url }}" alt="Image de l’article"></div>
                    <x-admin.field name="image" label="Choisir une image" type="file" accept="image/jpeg,image/png,image/webp" data-preview="imagePreview" data-max-megabytes="2" hint="JPG, PNG ou WebP, 2 Mo au plus. Sans image, une illustration neutre est affichée." />
                    @if ($article->image_url)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                            <label class="form-check-label" for="remove_image">Retirer l’image actuelle</label>
                        </div>
                    @endif
                </section>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Retour à la liste</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Enregistrer</button>
        </div>
    </form>
</x-admin.layout>
