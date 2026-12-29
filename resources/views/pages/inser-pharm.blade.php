<x-layout title="Projet INSER-PHARM" description="Formation et insertion de 150 jeunes dans les métiers du personnel de la pharmacie.">
    <x-page-header title="Projet INSER-PHARM" intro="Former et insérer 150 jeunes dans les métiers du personnel de la pharmacie." parent="Ressources" image="3" />

    <section class="rts-appointment-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ asset('theme/assets/images/appointment/bg.webp') }}')">
        <div class="container">
            <div class="rts-appointment-wrapper">
                <div class="row align-items-center gy-5 gx-lg-5">
                    <div class="col-lg-6">
                        <div class="rts-appointment-content-area">
                            <x-section-title eyebrow="Formation et insertion" title="Un métier en pharmacie pour 150 jeunes" variant="three">
                                <p class="desc">Avec INSER-PHARM, la FIPME accompagne des jeunes vers les métiers du personnel de la pharmacie, de la formation jusqu’à l’emploi.</p>
                            </x-section-title>
                            <div class="appointment-item-wrapper">
                                @foreach ([['fa-graduation-cap', 'Se former', 'Une formation aux métiers du personnel de la pharmacie.'], ['fa-briefcase-medical', 'S’insérer', 'Un accompagnement jusqu’à l’emploi.'], ['fa-circle-question', 'S’informer', 'Conditions, calendrier, dépôt de dossier : le secrétariat répond à vos questions.']] as [$icon, $title, $text])
                                    <div class="single-item">
                                        <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                        <div class="content">
                                            <h3 class="title">{{ $title }}</h3>
                                            <p class="desc">{{ $text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="rts-appointment-form-area">
                            <h2 class="title">Posez vos questions</h2>
                            <x-contact-form :subject="\App\Enums\ContactSubject::General" submit="Demander des informations" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
