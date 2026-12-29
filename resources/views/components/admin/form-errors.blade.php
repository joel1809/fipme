@props(['file' => null])

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Rien n’est enregistré. Corrigez les champs signalés{{ $file ? ', puis choisissez de nouveau '.$file.' si vous en aviez ajouté un' : '' }}.</div>
@endif
