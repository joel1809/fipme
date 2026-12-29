@props(['label', 'url' => null, 'accept', 'hint', 'required' => false, 'removable' => false])

@if ($url)
    <p class="mb-2"><a href="{{ $url }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>Ouvrir le fichier actuel</a></p>
@endif

<x-admin.field name="file" :label="$label" type="file" :required="$required" :accept="$accept" :data-max-megabytes="App\Support\Uploads::maxMegabytes()" :hint="$hint.' '.App\Support\Uploads::maxMegabytes().' Mo au plus.'" />

@if ($url && $removable)
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="remove_file" name="remove_file" value="1">
        <label class="form-check-label" for="remove_file">Retirer le fichier actuel</label>
    </div>
@endif
