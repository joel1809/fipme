@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'options' => null, 'placeholder' => null])

@php
    $current = old($name, $value);
    $isInvalid = $errors->has($name);
    $choices = collect($options)->mapWithKeys(fn ($option, $key): array => $option instanceof BackedEnum ? [$option->value => $option->label()] : [$key => $option]);
    $control = $attributes->class(['is-invalid' => $isInvalid])->merge([
        'id' => $name,
        'name' => $name,
        'required' => $required,
        'placeholder' => $placeholder,
        'aria-describedby' => trim(($hint ? $name.'-hint ' : '').($isInvalid ? $name.'-error' : '')) ?: null,
        'aria-invalid' => $isInvalid ? 'true' : null,
    ]);
@endphp

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }} @if ($required)<span class="req" aria-hidden="true">*</span>@endif</label>
    @if ($options !== null)
        <select {{ $control->class('form-select') }}>
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($choices as $choice => $text)
                <option value="{{ $choice }}" @selected((string) $current === (string) $choice)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea {{ $control->class('form-control') }}>{{ $current }}</textarea>
    @elseif ($type === 'password')
        <div class="pw-wrap">
            <input type="password" {{ $control->class('form-control') }}>
            <button type="button" class="pw-toggle" data-toggle-password="{{ $name }}" aria-label="Afficher le mot de passe" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
        </div>
    @else
        <input type="{{ $type }}" value="{{ $current }}" {{ $control->class('form-control') }}>
    @endif
    @if ($hint)
        <div class="form-text" id="{{ $name }}-hint">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="invalid-feedback d-block" id="{{ $name }}-error">{{ $message }}</div>
    @enderror
</div>
