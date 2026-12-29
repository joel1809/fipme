@props(['name'])

@php
    $photo = collect(['webp', 'jpg', 'png'])
        ->map(fn (string $extension): string => 'images/equipe/'.\Illuminate\Support\Str::slug($name).'.'.$extension)
        ->first(fn (string $path): bool => is_file(public_path($path)));

    $initials = \Illuminate\Support\Str::of($name)
        ->replaceMatches('/^(Dr|DHC|Mme|M\.|Feu)\s+/u', '')
        ->explode(' ')
        ->filter(fn (string $word): bool => mb_strlen($word) > 2)
        ->pipe(fn ($words) => mb_substr($words->first(), 0, 1).mb_substr($words->last(), 0, 1));
@endphp

@if ($photo)
    <img {{ $attributes->class('fipme-avatar') }} src="{{ asset($photo) }}" alt="{{ $name }}" loading="lazy">
@else
    <span {{ $attributes->class('fipme-avatar') }} aria-hidden="true">{{ mb_strtoupper($initials) }}</span>
@endif
