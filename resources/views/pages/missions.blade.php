<x-layout title="Nos missions" description="Unir, coordonner, défendre, financer et représenter les PME ivoiriennes : les cinq missions de la FIPME.">
    <x-page-header title="Nos missions" intro="Cinq engagements pour faire grandir les PME ivoiriennes." parent="La FIPME" image="3" />

    <section class="rts-service-area rts-section-gap">
        <div class="container">
            <h2 class="visually-hidden">Les cinq missions</h2>
            <div class="rts-service-wrapper rts-service-inner">
                <div class="row g-4 justify-content-center">
                    @foreach (config('fipme.network.missions') as $mission)
                        <div class="col-xl-4 col-md-6">
                            <x-service-card :icon="$mission['icon']" :title="$mission['title']" :text="$mission['text']" :number="$loop->iteration" :image="'services/'.['01', '02', '03', '08', '10'][$loop->index].'.webp'" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="rts-service-area rts-section-gap fipme-bg fipme-bg--tint">
        <div class="container">
            <x-section-title eyebrow="Sur le terrain" title="Comment nous agissons" variant="three" center />
            <div class="rts-service-wrapper-three">
                <div class="row g-4 justify-content-center">
                    @foreach (config('fipme.network.activities') as $activity)
                        <div class="col-xl-4 col-md-6">
                            <x-round-card :icon="$activity['icon']" :title="$activity['title']" :text="$activity['text']" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner eyebrow="Agir ensemble" title="Portez ces missions avec nous" :href="route('membership.companies')" label="Adhérer à la FIPME" />
</x-layout>
