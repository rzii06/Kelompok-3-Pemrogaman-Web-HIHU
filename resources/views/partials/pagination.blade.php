@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-outline-variant bg-surface-container-low">
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
            Menampilkan <span class="font-label text-on-surface">{{ $paginator->firstItem() }}</span>
            – <span class="font-label text-on-surface">{{ $paginator->lastItem() }}</span>
            dari <span class="font-label text-on-surface">{{ $paginator->total() }}</span> data
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2.5 py-1.5 font-label text-label-md text-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-md tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md tabular-nums hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                    Berikutnya
                </a>
            @else
                <span class="px-3 py-1.5 rounded bg-surface-container border border-outline-variant text-on-surface-variant/50 font-label text-label-md cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
