@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col gap-3 border-t border-forest/10 pt-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-charcoal/55">
            Showing {{ $paginator->firstItem() ?: 0 }} to {{ $paginator->lastItem() ?: 0 }} of {{ $paginator->total() }} results
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Previous page" class="inline-flex min-h-9 items-center justify-center rounded-full border border-forest/10 bg-white px-4 text-xs font-semibold text-charcoal/35">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="inline-flex min-h-9 items-center justify-center rounded-full border border-forest/15 bg-white px-4 text-xs font-semibold text-forest transition hover:border-emerald hover:bg-ivory focus:outline-none focus:ring-2 focus:ring-gold">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="px-2 text-xs text-charcoal/45">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full border border-forest bg-forest px-3 text-xs font-bold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Go to page {{ $page }}" class="inline-flex h-9 min-w-9 items-center justify-center rounded-full border border-forest/10 bg-white px-3 text-xs font-semibold text-forest transition hover:border-emerald hover:bg-ivory focus:outline-none focus:ring-2 focus:ring-gold">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page" class="inline-flex min-h-9 items-center justify-center rounded-full border border-forest/15 bg-white px-4 text-xs font-semibold text-forest transition hover:border-emerald hover:bg-ivory focus:outline-none focus:ring-2 focus:ring-gold">Next</a>
            @else
                <span aria-disabled="true" aria-label="Next page" class="inline-flex min-h-9 items-center justify-center rounded-full border border-forest/10 bg-white px-4 text-xs font-semibold text-charcoal/35">Next</span>
            @endif
        </div>
    </nav>
@endif
