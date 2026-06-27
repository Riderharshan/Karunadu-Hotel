@if ($paginator->hasPages())
<nav class="karunadu-pagination" aria-label="Page navigation">
    <div class="pagination-info">
        Showing <strong>{{ $paginator->firstItem() }}</strong> – <strong>{{ $paginator->lastItem() }}</strong>
        of <strong>{{ $paginator->total() }}</strong> rooms
    </div>
    <ul class="pagination-list">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <li class="page-btn disabled" aria-disabled="true">
                <span><i class="fas fa-chevron-left"></i></span>
            </li>
        @else
            <li class="page-btn">
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-btn disabled"><span>{{ $element }}</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-btn active" aria-current="page"><span>{{ $page }}</span></li>
                    @else
                        <li class="page-btn"><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <li class="page-btn">
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        @else
            <li class="page-btn disabled" aria-disabled="true">
                <span><i class="fas fa-chevron-right"></i></span>
            </li>
        @endif

    </ul>
</nav>
@endif
