@props(['icon', 'title'])

<div class="empty-state">
    <div class="empty-icon"><i class="bi {{ $icon }}" aria-hidden="true"></i></div>
    <h2>{{ $title }}</h2>
    <p>{{ $slot }}</p>
</div>
