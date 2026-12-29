@props(['article'])

{{-- Sans photo d'origine, une image du thème teintée aux couleurs de la FIPME sert d'illustration neutre. --}}
@if ($article->image_url)
    <img {{ $attributes->class('fipme-cover') }} src="{{ $article->image_url }}" alt="" loading="lazy">
@else
    <span {{ $attributes->class('fipme-cover fipme-cover--default') }} style="--bg: url('{{ asset('theme/assets/images/blog/'.(11 + $article->id % 9).'.webp') }}')" aria-hidden="true">
        <i class="fa-light {{ $article->category->icon() }}"></i>
    </span>
@endif
