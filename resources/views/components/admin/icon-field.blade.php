{{-- Choix d'une icône du site : la page doit charger Font Awesome --}}
@props(['name', 'label', 'icons', 'value' => null])

@php($current = old($name, $value?->value))

<fieldset class="mb-3" @error($name) aria-describedby="{{ $name }}-error" @enderror>
    <legend class="form-label">{{ $label }} <span class="req" aria-hidden="true">*</span></legend>
    <div class="icon-choices">
        @foreach ($icons as $icon)
            <label class="icon-choice">
                <input class="visually-hidden" type="radio" name="{{ $name }}" value="{{ $icon->value }}" required @checked($current === $icon->value)>
                <i class="fa-light {{ $icon->value }}" aria-hidden="true"></i>
                <span>{{ $icon->label() }}</span>
            </label>
        @endforeach
    </div>
    @error($name)
        <div class="invalid-feedback d-block" id="{{ $name }}-error">{{ $message }}</div>
    @enderror
</fieldset>
