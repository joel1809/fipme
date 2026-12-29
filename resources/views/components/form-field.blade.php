@props(['name', 'label', 'icon', 'type' => 'text', 'required' => false])

<div class="col-md-6">
    <label for="{{ $name }}">{{ $label }} @if ($required)<span aria-hidden="true">*</span>@endif</label>
    <div class="single-input">
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" @required($required) {{ $attributes }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
        <span class="icon" aria-hidden="true"><i class="fa-regular {{ $icon }}"></i></span>
    </div>
    @error($name) <p class="field-error" id="{{ $name }}-error">{{ $message }}</p> @enderror
</div>
