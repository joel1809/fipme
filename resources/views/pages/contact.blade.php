@php($contact = config('fipme.site.contact'))

<x-layout title="Nos contacts" description="Adresse, téléphone, e-mail et formulaire de contact de la FIPME à Abidjan.">
    <x-page-header title="Nos contacts" intro="Une question, un projet, un partenariat ? Écrivez-nous." image="7" />

    <section class="rts-contact-area rts-section-gap" aria-label="Formulaire de contact">
        <div class="container">
            <div class="rts-maps-contact-area">
                <div class="rts-contact-wrapper">
                    <p class="subtitle">Parlons-en</p>
                    <h2 class="title h3">Écrivez-nous, le secrétariat vous répond</h2>
                    <x-contact-form />
                </div>
                <div class="rts-maps-area">
                    <iframe title="Plan du quartier Cocody 2-Plateaux Vallons" src="https://www.google.com/maps?q={{ urlencode($contact['map_query']) }}&hl=fr&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <section class="rts-contact-info-area rts-section-gap" aria-label="Coordonnées">
        <div class="container">
            <div class="row g-4">
                @foreach ([
                    ['fa-phone', 'Téléphone', $contact['phone'], 'tel:'.str_replace(' ', '', $contact['phone']), null],
                    ['fa-envelope', 'E-mail', $contact['email'], 'mailto:'.$contact['email'], null],
                    ['fa-location-dot', 'Adresse', $contact['address'], null, $contact['postal_box']],
                    ['fa-clock', 'Horaires', $contact['hours'], null, $contact['closed']],
                ] as [$icon, $label, $value, $href, $more])
                    <div class="col-xl-3 col-md-6">
                        <div class="contact-info-item">
                            <div class="icon"><i class="fa-light {{ $icon }}" aria-hidden="true"></i></div>
                            <div class="content">
                                <span>{{ $label }}</span>
                                <h3 class="h4">@if ($href)<a href="{{ $href }}">{{ $value }}</a>@else{{ $value }}@endif</h3>
                                @if ($more)
                                    <p>{{ $more }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
