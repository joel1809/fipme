@props(['role', 'href', 'label'])

<div class="single-widget category-widget fipme-president">
    <x-avatar name="Dr Kanigui M.H. Ouattara" />
    <p class="title h4">Dr Kanigui M.H. Ouattara</p>
    <p>{{ $role }}</p>
    <a href="{{ $href }}" class="rts-btn btn-primary">{{ $label }} <i class="fa-regular fa-arrow-right" aria-hidden="true"></i></a>
</div>
