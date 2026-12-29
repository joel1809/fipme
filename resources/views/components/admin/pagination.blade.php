<div class="table-footer">
    <span>{{ $paginator->firstItem() }} à {{ $paginator->lastItem() }} sur {{ $paginator->total() }}</span>
    @if ($paginator->hasPages())
        <nav aria-label="Pagination">
            <ul class="pagination pagination-sm mb-0">
                @unless ($paginator->onFirstPage())
                    <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente"><i class="bi bi-chevron-left" aria-hidden="true"></i></a></li>
                @endunless
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                    @else
                        @foreach ($element as $page => $url)
                            <li @class(['page-item', 'active' => $page === $paginator->currentPage()])>
                                <a class="page-link" href="{{ $url }}" aria-label="Page {{ $page }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                            </li>
                        @endforeach
                    @endif
                @endforeach
                @if ($paginator->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante"><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
                @endif
            </ul>
        </nav>
    @endif
</div>
