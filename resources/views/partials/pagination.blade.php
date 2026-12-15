@if ($paginator->hasPages())
    <div class="mt-4 flex items-center justify-between text-sm">
        @if ($paginator->onFirstPage())
            <span class="text-gray-400">&laquo; Sebelumnya</span>
        @else
            <a class="text-emerald-700" href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif

        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="text-emerald-700" href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
        @else
            <span class="text-gray-400">Berikutnya &raquo;</span>
        @endif
    </div>
@endif
