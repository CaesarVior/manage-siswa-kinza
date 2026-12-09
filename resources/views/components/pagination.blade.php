@if ($paginator->hasPages())
    <div class="pagination-bar">
        <span>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} siswa</span>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link is-disabled">&lsaquo; Prev</span>
            @else
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}">&lsaquo; Prev</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span class="page-link is-active">{{ $page }}</span>
                @else
                    <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}">Next &rsaquo;</a>
            @else
                <span class="page-link is-disabled">Next &rsaquo;</span>
            @endif
        </div>
    </div>
@endif
