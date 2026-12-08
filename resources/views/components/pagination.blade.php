@if ($paginator->hasPages())
    <div class="pagination-bar">
        <div class="tabular">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} siswa
        </div>

        <nav class="pagination-links" aria-label="Navigasi Halaman">
            @if ($paginator->onFirstPage())
                <span class="page-link is-disabled" aria-disabled="true">&lsaquo; Sebelumnya</span>
            @else
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Sebelumnya</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page === $paginator->currentPage())
                    <span class="page-link is-active tabular" aria-current="page">{{ $page }}</span>
                @else
                    <a class="page-link tabular" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rsaquo;</a>
            @else
                <span class="page-link is-disabled" aria-disabled="true">Berikutnya &rsaquo;</span>
            @endif
        </nav>
    </div>
@endif
