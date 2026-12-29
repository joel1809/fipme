@props(['placement', 'size'])

@php
    $name = $placement->value;
    $current = (int) old($name, $size);
@endphp

<section class="card card-pad mb-3">
    <div class="row g-4 align-items-center">
        <div class="col-md-6">
            <h2 class="form-section-title">{{ $placement->label() }}</h2>
            <p class="form-section-desc">{{ $placement->description() }}</p>
            <div class="d-flex justify-content-between">
                <label class="form-label" for="{{ $name }}">Taille du logo<span class="visually-hidden"> en pixels, {{ $placement->label() }}</span></label>
                <output class="form-label" for="{{ $name }}" id="{{ $name }}-size" aria-live="off">{{ $current }} px</output>
            </div>
            <input type="range" class="form-range" id="{{ $name }}" name="{{ $name }}" value="{{ $current }}" min="{{ $placement->minSize() }}" max="{{ $placement->maxSize() }}" aria-describedby="{{ $name }}-hint" data-logo-size>
            <div class="form-text" id="{{ $name }}-hint">Taille conseillée : {{ $placement->defaultSize() }} px.</div>
            @error($name)
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <div class="logo-preview logo-preview--{{ $name }}" id="{{ $name }}-preview" style="--logo-size: {{ $current }}px"><img src="{{ asset('images/logo.jpg') }}" alt=""></div>
        </div>
    </div>
</section>
