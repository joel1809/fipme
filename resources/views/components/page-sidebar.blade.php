{{-- Colonne latérale de la page service : pages de la même rubrique du menu, documents, contact --}}
@props([
    'title',
    'downloads' => [],
    'contactTitle' => 'Une question ? Notre équipe vous répond',
    'contactLabel' => 'Nous écrire',
])

@php($links = collect(config('fipme.site.navigation'))->firstWhere('label', $title)['children'])

<aside class="rts-widget-wrapper">
    {{ $slot }}

    <div class="single-widget category-widget">
        <h2 class="widget-title">{{ $title }}</h2>
        <ul class="category-list">
            @foreach ($links as $link)
                <li><a href="{{ route($link['route']) }}" @if (request()->routeIs($link['route'])) aria-current="page" @endif>{{ $link['label'] }} <i class="fa-light fa-arrow-right" aria-hidden="true"></i></a></li>
            @endforeach
        </ul>
    </div>

    @if ($downloads)
        <div class="single-widget download-widget">
            <h2 class="widget-title cw">À télécharger</h2>
            <div class="download-list">
                @foreach ($downloads as $download)
                    <div class="download-item">
                        <div class="content-area">
                            <span class="icon"><i class="fa-light {{ $download['icon'] }}" aria-hidden="true"></i></span>
                            <div class="content">
                                <h3 class="title"><a href="{{ $download['href'] }}">{{ $download['label'] }}</a></h3>
                                <span class="subtitle">{{ $download['type'] }}</span>
                            </div>
                        </div>
                        <a href="{{ $download['href'] }}" class="donwload-btn" tabindex="-1" aria-hidden="true"><i class="fa-light fa-arrow-down"></i></a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="single-widget contact-widget">
        <div class="content">
            <x-logo light />
            <p class="title h4">{{ $contactTitle }}</p>
            <a href="{{ route('contact.create') }}" class="rts-btn btn-primary">{{ $contactLabel }}</a>
        </div>
    </div>
</aside>
