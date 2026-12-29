@props(['name'])

@php($initials = Str::of($name)->explode(' ')->filter()->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->implode(''))

<span {{ $attributes->class('avatar') }} aria-hidden="true">{{ $initials }}</span>
