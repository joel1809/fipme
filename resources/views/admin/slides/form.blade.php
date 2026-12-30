<x-admin.layout :title="$slide->exists ? 'Modifier le slide' : 'Nouveau slide'" parent="Slides" parent-route="admin.slides.index">
    <x-admin.form-errors file="l’image" />

    <form class="form-narrow" action="{{ $slide->exists ? route('admin.slides.update', $slide) : route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($slide->exists)
            @method('PUT')
        @endif

        <section class="card card-pad mb-3">
            <h2 class="form-section-title">Image</h2>
            <p class="form-section-desc">Le texte recouvre la partie gauche : placez le sujet de la photo à droite.</p>
            <div class="image-preview" id="imagePreview" @if (! $slide->image_url) hidden @endif><img src="{{ $slide->image_url }}" alt="Image du slide"></div>
            <x-admin.field name="image" :label="$slide->exists ? 'Remplacer l’image' : 'Choisir une image'" type="file" :required="! $slide->exists" accept="image/jpeg,image/png,image/webp" data-preview="imagePreview" data-max-megabytes="2" hint="JPG, PNG ou WebP, 2 Mo au plus. Largeur conseillée : 1 600 pixels ou plus." />
        </section>

        <section class="card card-pad mb-3">
            <h2 class="form-section-title mb-3">Texte</h2>
            <x-admin.field name="subtitle" label="Surtitre" :value="$slide->subtitle" maxlength="60" hint="Une ligne courte au-dessus du titre, comme « JNPPME 2026 »." />
            <x-admin.field name="title" label="Titre" :value="$slide->title" required maxlength="60" />
            <x-admin.field name="highlight" label="Fin du titre, en très grand" :value="$slide->highlight" maxlength="20" hint="Un seul mot de préférence, affiché en vert sous le titre. 20 caractères au plus." />
            <x-admin.field name="text" label="Texte" type="textarea" :value="$slide->text" rows="3" maxlength="200" hint="Une ou deux phrases, 200 caractères au plus." />
        </section>

        <section class="card card-pad mb-3">
            <h2 class="form-section-title">Bouton</h2>
            <p class="form-section-desc">Facultatif : laissez les deux champs vides pour ne pas afficher de bouton.</p>
            <x-admin.field name="button_label" label="Texte du bouton" :value="$slide->button_label" maxlength="30" />
            <x-admin.field name="url" label="Page à ouvrir" :value="$slide->url" maxlength="255" list="sitePages" autocomplete="off" placeholder="/missions ou https://…" hint="Choisissez une page du site dans la liste, ou collez une adresse complète." />
            <datalist id="sitePages">
                @foreach ($pages as $path => $label)
                    <option value="{{ $path }}">{{ $label }}</option>
                @endforeach
            </datalist>
        </section>

        <section class="card card-pad">
            <h2 class="form-section-title mb-3">Affichage</h2>
            <x-admin.field name="is_visible" label="État" :value="(int) $slide->is_visible" :options="[1 => 'Affiché', 0 => 'Masqué']" required hint="Un slide masqué reste ici, mais n’apparaît plus sur l’accueil." />
            <x-admin.form-actions :back="route('admin.slides.index')" />
        </section>
    </form>
</x-admin.layout>
