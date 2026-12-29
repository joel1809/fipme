@php
    $uploads = config('fipme.site.uploads_url');
    $downloads = array_filter([
        $publication?->file_url ? ['label' => $publication->title, 'type' => $publication->fileType(), 'icon' => $publication->icon(), 'href' => $publication->file_url] : null,
        ['label' => 'Adhésion association', 'type' => 'Word', 'icon' => 'fa-file-word', 'href' => $uploads.'/'.config('fipme.library.forms.associations')],
        ['label' => 'Adhésion entreprise', 'type' => 'Word', 'icon' => 'fa-file-word', 'href' => $uploads.'/'.config('fipme.library.forms.companies')],
    ]);
@endphp

<x-layout title="Bibliothèque documentaire" description="Statuts, règlement intérieur, rapports d’audit et publications de la FIPME.">
    <x-page-header title="Bibliothèque documentaire" intro="Textes fondateurs, rapports et publications de la fédération." parent="Ressources" image="4" />

    <section class="rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper">
                        @forelse ($groups as $category => $documents)
                            <div class="fipme-group">
                                <h2 class="title">{{ $category }}</h2>
                                <div class="project-item-wrapper fipme-pairs">
                                    @foreach ($documents as $document)
                                        @php($url = $document->file_url)
                                        <x-file-card
                                            :icon="$url ? $document->icon() : 'fa-file-lines'"
                                            :title="$document->title"
                                            :meta="$document->year"
                                            :href="$url ?? route('contact.create', ['objet' => 'renseignement'])"
                                            :label="$url ? 'Télécharger' : 'Sur demande'"
                                            :external="$url !== null"
                                        />
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="fipme-empty">
                                <p>Aucun document n’est en ligne pour le moment.</p>
                                <a href="{{ route('contact.create', ['objet' => 'renseignement']) }}" class="rts-btn btn-primary">Demander un document</a>
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="col-lg-4">
                    <x-page-sidebar title="Ressources" :downloads="$downloads" contact-title="Un document introuvable ? Demandez-le" />
                </div>
            </div>
        </div>
    </section>
</x-layout>
