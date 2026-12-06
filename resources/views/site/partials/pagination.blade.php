{{-- Website pagination: ‹ 1 2 3 › in the site's style. Needs: $paginator (a LengthAwarePaginator). --}}
@php
    $pgCurrent = $paginator->currentPage();
    $pgLast = $paginator->lastPage();
    // First, last, and two either side of the current page; "…" fills the gaps.
    $pgPages = collect(range(1, max(1, $pgLast)))->filter(fn ($p) => $p === 1 || $p === $pgLast || abs($p - $pgCurrent) <= 1)->values();
    $pgBox = 'flex h-11 min-w-11 items-center justify-center border px-3 text-sm font-semibold transition';
@endphp
@if ($paginator->hasPages())
    <nav class="flex flex-col items-center gap-4" aria-label="Pages">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $pgBox }} border-line text-slate-300" aria-disabled="true"><x-svg-icon name="chevron-left" class="size-4" /><span class="sr-only">Previous</span></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $pgBox }} border-line text-ink hover:border-ink"><x-svg-icon name="chevron-left" class="size-4" /><span class="sr-only">Previous</span></a>
                @endif
            </li>
            @foreach ($pgPages as $i => $page)
                @if ($i > 0 && $page - $pgPages[$i - 1] > 1)
                    <li><span class="{{ $pgBox }} border-transparent text-slate-400">…</span></li>
                @endif
                <li>
                    @if ($page === $pgCurrent)
                        <span class="{{ $pgBox }} border-ink bg-ink text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="{{ $pgBox }} border-line text-ink hover:border-ink">{{ $page }}</a>
                    @endif
                </li>
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $pgBox }} border-line text-ink hover:border-ink"><x-svg-icon name="chevron-right" class="size-4" /><span class="sr-only">Next</span></a>
                @else
                    <span class="{{ $pgBox }} border-line text-slate-300" aria-disabled="true"><x-svg-icon name="chevron-right" class="size-4" /><span class="sr-only">Next</span></span>
                @endif
            </li>
        </ul>
        <p class="text-sm text-slate-500">Page {{ $pgCurrent }} of {{ $pgLast }}</p>
    </nav>
@endif
