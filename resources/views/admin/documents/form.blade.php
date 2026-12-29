<x-admin.layout :title="$document->exists ? 'Modifier le document' : 'Nouveau document'" parent="Documents" parent-route="admin.documents.index">
    <x-admin.form-errors file="le fichier" />

    <form class="form-narrow" action="{{ $document->exists ? route('admin.documents.update', $document) : route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($document->exists)
            @method('PUT')
        @endif

        <section class="card card-pad mb-3">
            <h2 class="form-section-title mb-3">Le document</h2>
            <x-admin.field name="title" label="Titre" :value="$document->title" required maxlength="200" />
            <x-admin.field name="category" label="Catégorie" :value="$document->category?->value" :options="App\Enums\DocumentCategory::cases()" placeholder="Choisir…" required hint="La publication la plus récente est aussi mise en avant sur l’accueil." />
            <x-admin.field name="year" label="Année" type="number" :value="$document->year" required min="1995" :max="now()->year + 1" />
        </section>

        <section class="card card-pad">
            <h2 class="form-section-title mb-3">Le fichier</h2>
            <x-admin.file-field :label="$document->file_url ? 'Remplacer le fichier' : 'Choisir un fichier'" :url="$document->file_url" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" hint="PDF, Word, Excel, JPG ou PNG. Sans fichier, le document est affiché « Sur demande »." removable />
            <div class="mt-3"><x-admin.form-actions :back="route('admin.documents.index')" /></div>
        </section>
    </form>
</x-admin.layout>
