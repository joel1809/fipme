{{-- variant : home (accueil 1, à placer dans .rts-blog-wrapper), inner (page blog, dans .rts-blog-wrapper.blog-two.blog-inner) --}}
@props(['article', 'heading' => 'h3', 'variant' => 'inner'])

@php($url = route('articles.show', $article))

<article class="single-blog">
    @if ($variant === 'home')
        <ul class="blog-meta">
            <li><i class="fa-light fa-clock" aria-hidden="true"></i> <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_date }}</time></li>
            <li><i class="fa-light fa-folder" aria-hidden="true"></i> {{ $article->category->label() }}</li>
        </ul>
        <{{ $heading }} class="title"><a href="{{ $url }}">{{ $article->title }}</a></{{ $heading }}>
        <div class="blog-thumb">
            <a href="{{ $url }}" tabindex="-1" aria-hidden="true"><x-article-cover :article="$article" /></a>
        </div>
        <p class="desc">{{ $article->excerpt }}</p>
        <a href="{{ $url }}" class="rts-btn text-btn">Lire la suite<span class="visually-hidden"> : {{ $article->title }}</span> <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
    @else
        <div class="blog-thumb">
            <a href="{{ $url }}" tabindex="-1" aria-hidden="true"><x-article-cover :article="$article" /></a>
            <span class="ct"><i class="fa-light fa-tags" aria-hidden="true"></i> {{ $article->category->label() }}</span>
        </div>
        <div class="content">
            <ul class="blog-meta">
                <li><i class="fa-light fa-clock" aria-hidden="true"></i> <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_date }}</time></li>
            </ul>
            <{{ $heading }} class="title"><a href="{{ $url }}">{{ $article->title }}</a></{{ $heading }}>
            <p class="desc">{{ $article->excerpt }}</p>
            <a href="{{ $url }}" class="rts-btn text-btn">Lire la suite<span class="visually-hidden"> : {{ $article->title }}</span> <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    @endif
</article>
