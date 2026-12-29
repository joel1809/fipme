@if ($paginator->hasPages())
    <nav class="page-nav text-center mt-60" aria-label="Pagination">
        <ul>
            @unless ($paginator->onFirstPage())
                <li><a class="page-numbers" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente"><i class="fa-regular fa-chevrons-left" aria-hidden="true"></i></a></li>
            @endunless
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-numbers">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li @class(['active' => $page === $paginator->currentPage()])>
                            <a class="page-numbers" href="{{ $url }}" aria-label="Page {{ $page }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                        </li>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <li><a class="page-numbers" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante"><i class="fa-regular fa-chevrons-right" aria-hidden="true"></i></a></li>
            @endif
        </ul>
    </nav>
@endif
