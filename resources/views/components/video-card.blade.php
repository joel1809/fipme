{{-- Carte projet de l'accueil 2 : à placer dans .rts-project-area > .rts-project-wrapper --}}
@props(['video'])

@php($url = 'https://www.youtube.com/watch?v='.$video['youtube_id'])

<div class="single-item">
    <div class="content">
        <span class="ct">Web TV</span>
        <h3 class="title"><a class="popup-video" href="{{ $url }}">{{ $video['title'] }}</a></h3>
    </div>
    <div class="thumb">
        <img src="https://i.ytimg.com/vi/{{ $video['youtube_id'] }}/hqdefault.jpg" alt="" loading="lazy" width="480" height="360">
        <a class="rts-link popup-video" href="{{ $url }}" tabindex="-1" aria-hidden="true"><i class="fa-solid fa-play"></i></a>
    </div>
</div>
