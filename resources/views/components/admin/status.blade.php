@props(['status'])

<span class="status {{ $status->badge() }}">{{ $status->label() }}</span>
