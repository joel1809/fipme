<x-layout title="Web TV" description="Reportages, films bilans et spots : toutes les vidéos de la FIPME.">
    <x-page-header title="Web TV" intro="Reportages, films bilans et temps forts de la fédération." parent="Actualités" parent-route="articles.index" image="6" />

    <section class="rts-project-area rts-section-gap fipme-bg fipme-bg--dark" style="--bg: url('{{ asset('theme/assets/images/project/bg.webp') }}')">
        <div class="container">
            <x-section-title eyebrow="Vidéos" title="La fédération en action" variant="two" center light />
            <div class="rts-project-wrapper">
                <div class="row g-4 justify-content-center">
                    @foreach (config('fipme.library.videos') as $video)
                        <div class="col-xl-4 col-md-6"><x-video-card :video="$video" /></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layout>
