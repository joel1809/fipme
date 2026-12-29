@props(['action', 'confirm', 'label', 'compact' => false])

<form action="{{ $action }}" method="POST" data-confirm="{{ $confirm }}">
    @csrf
    @method('DELETE')
    @if ($compact)
        <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="{{ $label }}" title="{{ $label }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
    @else
        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1" aria-hidden="true"></i>{{ $label }}</button>
    @endif
</form>
