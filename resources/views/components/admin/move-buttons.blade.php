{{-- Place d'une ligne dans la liste, avec les boutons pour la monter ou la descendre --}}
@props(['name', 'action', 'position', 'isLast'])

<form class="d-flex align-items-center gap-1" action="{{ $action }}" method="POST">
    @csrf
    @method('PUT')
    <span class="order-number">{{ $position }}</span>
    <button type="submit" class="btn btn-outline-secondary btn-sm" name="position" value="{{ $position - 1 }}" aria-label="Monter « {{ $name }} »" title="Monter" @disabled($position === 1)><i class="bi bi-arrow-up" aria-hidden="true"></i></button>
    <button type="submit" class="btn btn-outline-secondary btn-sm" name="position" value="{{ $position + 1 }}" aria-label="Descendre « {{ $name }} »" title="Descendre" @disabled($isLast)><i class="bi bi-arrow-down" aria-hidden="true"></i></button>
</form>
