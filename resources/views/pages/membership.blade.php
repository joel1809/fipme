@php
    $isAssociation = $type === 'associations';
    $subject = $isAssociation ? \App\Enums\ContactSubject::AssociationMembership : \App\Enums\ContactSubject::CompanyMembership;
    $title = $isAssociation ? 'Adhésion des associations' : 'Adhésion des entreprises';
    $form = config('fipme.site.uploads_url').'/'.config('fipme.library.forms.'.$type);
    $email = config('fipme.site.contact.email');
    $reasons = [
        ['fa-landmark', 'Une voix commune', 'La fédération porte vos attentes auprès des pouvoirs publics.'],
        ['fa-chalkboard-user', 'Des ateliers et formations', 'Pour renforcer les compétences des dirigeants.'],
        ['fa-people-group', 'Un réseau national', 'Des professionnels de tous les secteurs, dans toutes les régions.'],
        ['fa-calendar-star', 'Les rendez-vous de la fédération', 'Dont les JNPPME, grand rendez-vous annuel des PME.'],
    ];
@endphp

<x-layout :$title description="Rejoignez la FIPME : demande d’adhésion en ligne ou formulaire à télécharger.">
    <x-page-header :$title intro="Faites votre demande en ligne ou renvoyez-nous le formulaire papier." parent="Adhérer" image="{{ $isAssociation ? 4 : 2 }}" />

    <section class="rts-appointment-area rts-section-gap fipme-bg fipme-bg--light" style="--bg: url('{{ asset('theme/assets/images/appointment/bg.webp') }}')">
        <div class="container">
            <div class="rts-appointment-wrapper">
                <div class="row align-items-center gy-5 gx-lg-5">
                    <div class="col-lg-6">
                        <div class="rts-appointment-content-area">
                            <x-section-title eyebrow="Pourquoi adhérer" title="{{ $isAssociation ? 'Donnez plus de poids à votre association' : 'Ne restez pas seul face aux défis' }}" variant="three" />
                            <div class="appointment-item-wrapper">
                                @foreach ($reasons as [$icon, $heading, $text])
                                    <div class="single-item">
                                        <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                                        <div class="content">
                                            <h3 class="title">{{ $heading }}</h3>
                                            <p class="desc">{{ $text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="mt-5"><a class="fipme-link" href="{{ route($isAssociation ? 'membership.companies' : 'membership.associations') }}">{{ $isAssociation ? 'Vous représentez une entreprise ?' : 'Vous représentez une association ?' }}</a></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="rts-appointment-form-area">
                            <h2 class="title">Votre demande d’adhésion</h2>
                            <x-contact-form :subject="$subject" submit="Envoyer ma demande" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-section-gap" aria-label="Formulaire papier">
        <div class="container">
            <x-cta-strip class="mt-0" title="Vous préférez le papier ?" icon="fa-envelope" info="Remplissez-le, puis renvoyez-le à" :value="$email" value-href="mailto:{{ $email }}" :href="$form" label="Formulaire Word" external />
        </div>
    </section>
</x-layout>
