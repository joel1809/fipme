<x-admin.layout title="Slides" intro="Les grandes images en haut de l’accueil, dans leur ordre de passage. Quand aucun slide n’est affiché, l’accueil commence par la présentation de la fédération.">
    <x-slot:actions>
        <a href="{{ route('admin.slides.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nouveau slide</a>
    </x-slot:actions>

    <div class="card">
        @if ($slides->isEmpty())
            <x-admin.empty-state icon="bi-images" title="Aucun slide">Ajoutez la première image à afficher en haut de l’accueil.</x-admin.empty-state>
        @else
            <div class="table-responsive">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th scope="col">Ordre</th>
                            <th scope="col">Slide</th>
                            <th scope="col">Bouton</th>
                            <th scope="col">État</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($slides as $slide)
                            <tr>
                                <td><x-admin.move-buttons :name="$slide->title" :action="route('admin.slides.move', $slide)" :position="$loop->iteration" :is-last="$loop->last" /></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img class="thumb thumb--wide" src="{{ $slide->image_url }}" width="78" height="44" alt="" loading="lazy">
                                        <div class="cell-title">
                                            <a class="cell-main" href="{{ route('admin.slides.edit', $slide) }}">{{ $slide->title }} {{ $slide->highlight }}</a>
                                            @if ($slide->subtitle)
                                                <div class="cell-sub">{{ $slide->subtitle }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $slide->button_label ?? 'Aucun' }}</td>
                                <td><span class="status {{ $slide->is_visible ? 'status-success' : 'status-muted' }}">{{ $slide->is_visible ? 'Affiché' : 'Masqué' }}</span></td>
                                <td>
                                    <x-admin.row-actions :name="$slide->title" :view="$slide->link" view-label="Ouvrir le lien" :edit="route('admin.slides.edit', $slide)" :destroy="route('admin.slides.destroy', $slide)" :confirm="'Le slide « '.$slide->title.' » sera supprimé définitivement, avec son image.'" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin.layout>
