@php
    $library = config('fipme.library');
    $uploads = config('fipme.site.uploads_url');
@endphp

<x-layout title="Galerie photos et vidéos" description="Les temps forts de la FIPME en photos et en vidéos.">
    <x-page-header title="Galerie photos et vidéos" intro="Les temps forts de la fédération." parent="Actualités" parent-route="articles.index" image="6" />

    <section class="rts-project-area-three project-inner rts-section-gap" data-gallery>
        <div class="container">
            <x-section-title eyebrow="Photos" title="Nos albums" variant="two" center />
            <div class="rts-section-title-area">
                <div class="button-group filters-button-group">
                    <button type="button" class="button is-checked" data-filter="*">Tous</button>
                    @foreach ($library['photo_albums'] as $album)
                        <button type="button" class="button" data-filter=".album-{{ $loop->iteration }}">{{ $album['title'] }}</button>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="ms-portfolio-filter-area main-isotop project-inners">
            <div class="container-fluid">
                <div class="portfolio_wrap">
                    <div class="filter row g-4 filtermx">
                        @foreach ($library['photo_albums'] as $album)
                            @foreach ($album['photos'] as $photo)
                                <div class="grid-item-p element-item album-{{ $loop->parent->iteration }} col-xl-4 col-md-6">
                                    <div class="single-project-item">
                                        <div class="thumb"><img src="{{ $uploads.'/'.$photo }}" alt=""></div>
                                        <div class="body">
                                            <div class="content">
                                                <h3 class="title">{{ $album['title'] }}</h3>
                                                <span class="ct">Photo {{ $loop->iteration }}</span>
                                            </div>
                                            <a class="icon gallery-image" href="{{ $uploads.'/'.$photo }}" aria-label="Agrandir : {{ $album['title'] }}, photo {{ $loop->iteration }}"><i class="fa-regular fa-magnifying-glass-plus" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-project-area rts-section-gap fipme-bg fipme-bg--dark" style="--bg: url('{{ asset('theme/assets/images/project/bg.webp') }}')">
        <div class="container">
            <div class="rts-section-title-area">
                <x-section-title eyebrow="Vidéos" title="À voir sur la Web TV" light />
                <a href="{{ route('videos') }}" class="rts-btn btn-primary">Toutes les vidéos <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="rts-project-wrapper">
                <div class="row g-4">
                    @foreach (array_slice($library['videos'], 0, 6) as $video)
                        <div class="col-xl-4 col-md-6"><x-video-card :video="$video" /></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>
