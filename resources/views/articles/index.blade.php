@php($categories = \App\Enums\ArticleCategory::cases())

<x-layout title="{{ $category ? 'Actualités : '.$category->label() : 'Actualités' }}" description="Toute l’actualité de la FIPME : partenariats, formations, politiques publiques et vie de la fédération.">
    <x-page-header title="Actualités" intro="Partenariats, formations, politiques publiques et vie de la fédération." image="1" />

    <section class="rts-blog-area bg-inner rts-section-gap">
        <div class="container">
            <div class="fipme-toolbar rts-blog-sidebar-wrapper">
                <div class="single-widget">
                    <form class="search-widget" action="{{ route('articles.index') }}" method="GET" role="search">
                        <label class="visually-hidden" for="q">Rechercher une actualité</label>
                        <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Rechercher une actualité…">
                        @if ($category)
                            <input type="hidden" name="categorie" value="{{ $category->value }}">
                        @endif
                        <button type="submit" aria-label="Rechercher"><i class="fa-regular fa-magnifying-glass" aria-hidden="true"></i></button>
                    </form>
                    <nav class="tags-wrapper" aria-label="Catégories">
                        <a href="{{ route('articles.index', array_filter(['q' => $search])) }}" @if (! $category) aria-current="true" @endif>Toutes</a>
                        @foreach ($categories as $option)
                            <a href="{{ route('articles.index', array_filter(['q' => $search, 'categorie' => $option->value])) }}" @if ($category === $option) aria-current="true" @endif>{{ $option->label() }}</a>
                        @endforeach
                    </nav>
                    <p class="fipme-count" role="status">
                        {{ $articles->total() }} {{ $articles->total() > 1 ? 'actualités' : 'actualité' }}
                        @if ($search !== '') pour « {{ $search }} » @endif
                    </p>
                </div>
            </div>

            @if ($articles->isEmpty())
                <div class="fipme-empty">
                    <p>Aucune actualité ne correspond à cette recherche.</p>
                    <a href="{{ route('articles.index') }}" class="rts-btn btn-primary">Voir toutes les actualités</a>
                </div>
            @else
                <div class="rts-blog-wrapper blog-two blog-inner">
                    <div class="row g-4">
                        @foreach ($articles as $article)
                            <div class="col-lg-4 col-md-6">
                                <x-article-card :article="$article" heading="h2" />
                            </div>
                        @endforeach
                    </div>
                </div>
                {{ $articles->onEachSide(1)->links('components.pagination') }}
            @endif
        </div>
    </section>
</x-layout>
