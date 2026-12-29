<nav class="main-nav-area" aria-label="Navigation principale">
    <ul>
        <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Accueil</a></li>
        @foreach (config('fipme.site.navigation') as $item)
            @isset($item['children'])
                {{-- « articles.index » couvre aussi « articles.show » : la rubrique reste signalée sur ses sous-pages --}}
                @php($sectionRoutes = array_map(fn (string $route): string => str_contains($route, '.') ? strstr($route, '.', true).'.*' : $route, array_column($item['children'], 'route')))
                <li class="has-dropdown">
                    <a href="#" aria-haspopup="true" @class(['is-active' => request()->routeIs(...$sectionRoutes)])>{{ $item['label'] }}</a>
                    <ul class="submenu">
                        @foreach ($item['children'] as $child)
                            <li><a href="{{ route($child['route']) }}" @if (request()->routeIs($child['route'])) aria-current="page" @endif>{{ $child['label'] }}</a></li>
                        @endforeach
                    </ul>
                </li>
            @else
                <li><a href="{{ route($item['route']) }}" @if (request()->routeIs($item['route'])) aria-current="page" @endif>{{ $item['label'] }}</a></li>
            @endisset
        @endforeach
    </ul>
</nav>
