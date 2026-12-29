{{-- Boutons en bout de ligne : voir, modifier, supprimer --}}
@props(['name', 'edit', 'destroy', 'confirm', 'view' => null, 'viewLabel' => 'Voir'])

<div class="d-flex justify-content-end gap-1">
    @if ($view)
        <a class="btn btn-outline-secondary btn-sm" href="{{ $view }}" target="_blank" rel="noopener" aria-label="{{ $viewLabel }} : {{ $name }}" title="{{ $viewLabel }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
    @endif
    <a class="btn btn-outline-primary btn-sm" href="{{ $edit }}" aria-label="Modifier « {{ $name }} »" title="Modifier"><i class="bi bi-pencil" aria-hidden="true"></i></a>
    <x-admin.delete-button compact :action="$destroy" :label="'Supprimer « '.$name.' »'" :confirm="$confirm" />
</div>
