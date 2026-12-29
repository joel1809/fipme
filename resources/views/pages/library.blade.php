@php
    $uploads = config('fipme.site.uploads_url');
    $downloads = [
        ['label' => 'Magazine JNPPME', 'type' => 'PDF', 'icon' => 'fa-file-pdf', 'href' => $uploads.'/'.config('fipme.library.magazine.path')],
        ['label' => 'Adhésion association', 'type' => 'Word', 'icon' => 'fa-file-word', 'href' => $uploads.'/'.config('fipme.library.forms.associations')],
        ['label' => 'Adhésion entreprise', 'type' => 'Word', 'icon' => 'fa-file-word', 'href' => $uploads.'/'.config('fipme.library.forms.companies')],
    ];
@endphp

<x-layout title="Bibliothèque documentaire" description="Statuts, règlement intérieur, rapports d’audit et publications de la FIPME.">
    <x-page-header title="Bibliothèque documentaire" intro="Textes fondateurs, rapports et publications de la fédération." parent="Ressources" image="4" />

    <section class="rts-service-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="rts-project-details-wrapper">
                        @foreach (collect(config('fipme.library.documents'))->groupBy('category') as $category => $documents)
                            <div class="fipme-group">
                                <h2 class="title">{{ $category }}</h2>
                                <div class="project-item-wrapper fipme-pairs">
                                    @foreach ($documents as $document)
                                        <x-file-card
                                            :icon="$document['path'] ? 'fa-file-pdf' : 'fa-file-lines'"
                                            :title="$document['title']"
                                            :meta="$document['year']"
                                            :href="$document['path'] ? $uploads.'/'.$document['path'] : route('contact.create', ['objet' => 'renseignement'])"
                                            :label="$document['path'] ? 'Télécharger' : 'Sur demande'"
                                            :external="(bool) $document['path']"
                                        />
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4">
                    <x-page-sidebar title="Ressources" :downloads="$downloads" contact-title="Un document introuvable ? Demandez-le" />
                </div>
            </div>
        </div>
    </section>
</x-layout>
