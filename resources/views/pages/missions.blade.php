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

    <x-activities-section class="fipme-bg fipme-bg--tint" eyebrow="Sur le terrain" title="Comment nous agissons" />

    <x-cta-banner eyebrow="Agir ensemble" title="Portez ces missions avec nous" :href="route('membership.companies')" label="Adhérer à la FIPME" />
</x-layout>
