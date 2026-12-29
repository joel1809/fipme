{{-- Compte à rebours jusqu'au premier jour. fipme.js le fait défiler, puis affiche le message une fois l'heure venue. --}}
@props(['event'])

@php
    $isCountingDown = $event->starts_on?->isFuture() ?? false;
    $seconds = $isCountingDown ? (int) now()->diffInSeconds($event->starts_on) : 0;
    $units = [
        'days' => ['Jours', intdiv($seconds, 86400)],
        'hours' => ['Heures', intdiv($seconds, 3600) % 24],
        'minutes' => ['Minutes', intdiv($seconds, 60) % 60],
        'seconds' => ['Secondes', $seconds % 60],
    ];
    [$icon, $message] = match (true) {
        ! $event->isUpcoming() => ['fa-calendar-check', 'Cet événement est terminé'],
        $event->starts_on === null => ['fa-calendar-star', 'Dates à confirmer'],
        default => ['fa-calendar-star', 'C’est en ce moment'],
    };
@endphp

<div class="fipme-countdown fipme-photo" style="--bg: url('{{ asset('theme/assets/images/project/6.webp') }}')" @if ($isCountingDown) data-countdown="{{ $event->starts_on->toIso8601String() }}" @endif>
    @if ($isCountingDown)
        <div data-countdown-running>
            <p class="fipme-countdown__title">L’événement commence dans</p>
            <div class="fipme-countdown__units" role="timer">
                @foreach ($units as $unit => [$label, $value])
                    <div class="fipme-countdown__unit">
                        <span class="value" data-countdown-unit="{{ $unit }}">{{ str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="label">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <p class="fipme-countdown__message" data-countdown-message @if ($isCountingDown) hidden @endif><i class="fa-light {{ $icon }}" aria-hidden="true"></i> {{ $message }}</p>
</div>
