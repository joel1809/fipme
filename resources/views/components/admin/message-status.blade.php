@props(['message', 'status', 'icon', 'label'])

<form action="{{ route('admin.messages.update', $message) }}" method="POST">
    @csrf
    @method('PATCH')
    <input type="hidden" name="statut" value="{{ $status->value }}">
    <button type="submit" class="btn btn-outline-secondary"><i class="bi {{ $icon }} me-1" aria-hidden="true"></i>{{ $label }}</button>
</form>
