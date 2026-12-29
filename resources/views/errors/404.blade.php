<x-layout title="Page introuvable">
    <x-page-header title="Page introuvable" intro="Cette page n’existe pas ou a changé d’adresse." image="4" />

    <section class="rts-service-area rts-section-gap">
        <div class="container">
            <x-section-title eyebrow="Erreur 404" title="Reprenons depuis un endroit connu" variant="two" watermark="404" center>
                <p class="desc mx-auto">Retournez à l’accueil ou cherchez dans nos actualités.</p>
                <div class="fipme-actions justify-content-center">
                    <a href="{{ route('home') }}" class="rts-btn btn-primary">Accueil <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('articles.index') }}" class="rts-btn btn-primary-2">Actualités</a>
                </div>
            </x-section-title>
        </div>
    </section>
</x-layout>
