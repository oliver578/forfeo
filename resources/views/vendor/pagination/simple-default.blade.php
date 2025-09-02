@if ($paginator->hasPages())
    <nav>
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true"><span>{{ dtrans('pagination.previous') }}</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ dtrans('pagination.previous') }}</a></li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ dtrans('pagination.next') }}</a></li>
            @else
                <li class="disabled" aria-disabled="true"><span>{{ dtrans('pagination.next') }}</span></li>
            @endif
        </ul>
    </nav>
@endif
