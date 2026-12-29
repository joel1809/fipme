@props(['subject' => null, 'submit' => 'Envoyer le message'])

@php
    $subjects = \App\Enums\ContactSubject::cases();
    $selected = old('subject', $subject?->value ?? request('objet'));
@endphp

<form id="formulaire" class="fipme-form contact-form rts-contact-form" action="{{ route('contact.store') }}" method="POST" novalidate>
    @csrf

    @if (session('status'))
        <p class="fipme-alert fipme-alert--success" role="status"><i class="fa-regular fa-circle-check" aria-hidden="true"></i> {{ session('status') }}</p>
    @elseif ($errors->any())
        <p class="fipme-alert fipme-alert--error" role="alert"><i class="fa-regular fa-triangle-exclamation" aria-hidden="true"></i> Le formulaire contient des erreurs. Corrigez les champs signalés puis renvoyez-le.</p>
    @endif

    <div class="rts-contact-input-wrapper">
        <div class="row gci gcf">
            @if ($subject)
                <input type="hidden" name="subject" value="{{ $subject->value }}">
            @else
                <div class="col-12">
                    <label for="subject">Objet de la demande <span aria-hidden="true">*</span></label>
                    <div class="single-input">
                        <select id="subject" name="subject" required @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                            @foreach ($subjects as $option)
                                <option value="{{ $option->value }}" @selected($selected === $option->value)>{{ $option->label() }}</option>
                            @endforeach
                        </select>
                        <span class="icon" aria-hidden="true"><i class="fa-regular fa-chevron-down"></i></span>
                    </div>
                    @error('subject') <p class="field-error" id="subject-error">{{ $message }}</p> @enderror
                </div>
            @endif

            <x-form-field name="name" label="Nom et prénoms" icon="fa-user" autocomplete="name" required />
            <x-form-field name="organization" label="{{ $subject === \App\Enums\ContactSubject::AssociationMembership ? 'Nom de l’association' : 'Entreprise ou organisation' }}" icon="fa-building" autocomplete="organization" :required="(bool) $subject?->requiresOrganization()" />
            <x-form-field name="email" type="email" label="Adresse e-mail" icon="fa-envelope" autocomplete="email" required />
            <x-form-field name="phone" type="tel" label="Téléphone" icon="fa-phone" autocomplete="tel" placeholder="+225 …" />

            <div class="col-12">
                <label for="message">{{ $subject ? 'Présentez votre activité et votre demande' : 'Votre message' }} <span aria-hidden="true">*</span></label>
                <div class="single-input">
                    <textarea id="message" name="message" rows="5" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    <span class="icon" aria-hidden="true"><i class="fa-regular fa-comments"></i></span>
                </div>
                @error('message') <p class="field-error" id="message-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="visually-hidden" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="rts-btn btn-primary">{{ $submit }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></button>
        <p class="form-note">Les champs marqués d’un * sont obligatoires. Vos informations servent uniquement à traiter votre demande.</p>
    </div>
</form>
