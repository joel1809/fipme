@props(['title', 'intro' => null, 'parent' => null, 'parentRoute' => null, 'image' => 3, 'heading' => 'h1', 'current' => null])

<div class="rts-breadcrumb-area fipme-photo" style="--bg: url('{{ asset('theme/assets/images/breadcrumb/'.$image.'.webp') }}')">
    <div class="container">
        <div class="rts-breadcrumb-content-wrapper">
            <div class="breadcrumb-conntent-area">
                <{{ $heading }} class="title">{{ $title }}</{{ $heading }}>
                @if ($intro)
                    <p class="desc">{{ $intro }}</p>
                @endif
            </div>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb-list">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    @if ($parent)
                        <li aria-hidden="true"><span class="circle"></span></li>
                        <li>@if ($parentRoute)<a href="{{ route($parentRoute) }}">{{ $parent }}</a>@else<span>{{ $parent }}</span>@endif</li>
                    @endif
                    <li aria-hidden="true"><span class="circle"></span></li>
                    <li><span aria-current="page">{{ \Illuminate\Support\Str::limit($current ?? $title, 40) }}</span></li>
                </ol>
            </nav>
        </div>
    </div>
</div>
