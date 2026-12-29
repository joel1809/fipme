@props(['article'])

@if ($article->image_url)
    <img class="thumb" src="{{ $article->image_url }}" width="44" height="44" alt="" loading="lazy">
@else
    <span class="thumb" aria-hidden="true"><i class="bi bi-newspaper"></i></span>
@endif
