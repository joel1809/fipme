@props(['back'])

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Enregistrer</button>
    <a href="{{ $back }}" class="btn btn-outline-secondary">Annuler</a>
</div>
