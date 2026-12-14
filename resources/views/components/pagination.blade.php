@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" style="display:flex; justify-content:center; gap:6px; flex-wrap:wrap;">
        @if ($paginator->onFirstPage())
            <span class="btn btn-outline btn-sm" style="opacity:0.45; cursor:not-allowed;">&lsaquo; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline btn-sm">&lsaquo; Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="btn btn-outline btn-sm" style="cursor:default;">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="btn btn-primary btn-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="btn btn-outline btn-sm">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline btn-sm">Berikutnya &rsaquo;</a>
        @else
            <span class="btn btn-outline btn-sm" style="opacity:0.45; cursor:not-allowed;">Berikutnya &rsaquo;</span>
        @endif
    </nav>
@endif
