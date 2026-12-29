@php($shareUrl = urlencode(url()->current()))

<x-layout :title="$article->title" :description="$article->excerpt" :image="$article->image_url" type="article">
    <x-page-header title="Actualités" heading="p" :current="$article->title" parent="Actualités" parent-route="articles.index" image="1" />

    <section class="rts-blog-details-area rts-section-gap">
        <div class="container">
            <div class="row gy-5">
                <div class="col-xl-8">
                    <article class="rts-blog-details-wrapper">
                        <div class="thumbnails"><x-article-cover :article="$article" /></div>
                        <div class="inner-content-blog-details">
                            <ul class="blog-meta">
                                <li><i class="fa-light fa-clock" aria-hidden="true"></i> <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_date }}</time></li>
                                <li><i class="fa-light fa-tags" aria-hidden="true"></i> <a href="{{ route('articles.index', ['categorie' => $article->category->value]) }}">{{ $article->category->label() }}</a></li>
                            </ul>
                            <h1 class="title">{{ $article->title }}</h1>
                            <div class="qoute-wrapper">
                                <p class="fipme-lead">{{ $article->excerpt }}</p>
                            </div>
                            @if ($article->body)
                                {{-- Nettoyé à l'enregistrement par App\Support\ArticleHtml --}}
                                <div class="fipme-prose">{!! $article->body !!}</div>
                            @else
                                <a class="rts-btn btn-primary" href="{{ config('fipme.site.legacy_url').'/'.$article->slug.'/' }}" target="_blank" rel="noopener">Lire l’article complet sur fipme.ci <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
                            @endif
                            <div class="tag-social-wrapper">
                                <div class="tags-details">
                                    <span class="tag">Rubrique :</span>
                                    <a href="{{ route('articles.index', ['categorie' => $article->category->value]) }}">{{ $article->category->label() }}</a>
                                </div>
                                <div class="fipme-share">
                                    <span>Partager</span>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Partager sur Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Partager sur LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                                    <a href="https://wa.me/?text={{ urlencode($article->title.' ') }}{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                <aside class="col-xl-4">
                    <div class="rts-blog-sidebar-wrapper rts-sticky-top">
                        <div class="single-widget">
                            <h2 class="widget-title">Rechercher</h2>
                            <form class="search-widget" action="{{ route('articles.index') }}" method="GET" role="search">
                                <label class="visually-hidden" for="q">Rechercher une actualité</label>
                                <input type="search" id="q" name="q" placeholder="Rechercher…">
                                <button type="submit" aria-label="Rechercher"><i class="fa-regular fa-magnifying-glass" aria-hidden="true"></i></button>
                            </form>
                        </div>
                        @if ($recentArticles->isNotEmpty())
                            <div class="single-widget">
                                <h2 class="widget-title">À lire aussi</h2>
                                <div class="recent-post">
                                    @foreach ($recentArticles as $recent)
                                        <div class="single-post">
                                            <a class="thumb" href="{{ route('articles.show', $recent) }}" tabindex="-1" aria-hidden="true"><x-article-cover :article="$recent" /></a>
                                            <div class="content">
                                                <span class="date"><i class="fa-light fa-clock" aria-hidden="true"></i> <time datetime="{{ $recent->published_at->toDateString() }}">{{ $recent->published_date }}</time></span>
                                                <h3 class="title"><a href="{{ route('articles.show', $recent) }}">{{ $recent->title }}</a></h3>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="single-widget">
                            <h2 class="widget-title">Catégories</h2>
                            <ul class="category-list">
                                @foreach (\App\Enums\ArticleCategory::cases() as $option)
                                    <li><a href="{{ route('articles.index', ['categorie' => $option->value]) }}">{{ $option->label() }} <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layout>
