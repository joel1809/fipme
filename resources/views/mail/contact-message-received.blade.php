<x-mail::message>
# {{ $contactMessage->subject->label() }}

**Nom :** {{ $contactMessage->name }}<br>
@if ($contactMessage->organization)
**Organisation :** {{ $contactMessage->organization }}<br>
@endif
**E-mail :** {{ $contactMessage->email }}<br>
@if ($contactMessage->phone)
**Téléphone :** {{ $contactMessage->phone }}<br>
@endif

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Répondez à cet e-mail pour écrire directement à l’expéditeur.
</x-mail::message>
