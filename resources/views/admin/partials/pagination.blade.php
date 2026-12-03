{{-- Admin pagination: "Showing 1–20 of 45", rows-per-page picker and page numbers.
     Needs: $paginator (a LengthAwarePaginator). Optional: $label (e.g. 'enquiries'), $sizes (rows-per-page choices). --}}
@php
    $pgLabel = $label ?? 'items';
    $pgPer = $paginator->perPage();
    $pgCurrent = $paginator->currentPage();
    $pgLast = $paginator->lastPage();
    // Page numbers to show: first, last, and two either side of the current page.
    $pgPages = collect(range(1, max(1, $pgLast)))->filter(fn ($p) => $p === 1 || $p === $pgLast || abs($p - $pgCurrent) <= 2)->values();
@endphp
@if ($paginator->total() > 0)
    <nav class="zz-pg" aria-label="Pages">
        <p class="zz-pg__info">
            Showing <strong>{{ number_format($paginator->firstItem()) }}–{{ number_format($paginator->lastItem()) }}</strong> of <strong>{{ number_format($paginator->total()) }}</strong> {{ $pgLabel }}
        </p>

        <form method="GET" class="zz-pg__per">
            @foreach (request()->except(['per_page', 'page']) as $name => $value)
                @if (is_string($value))<input type="hidden" name="{{ $name }}" value="{{ $value }}">@endif
            @endforeach
            <label for="zz-pg-per">Show</label>
            <select id="zz-pg-per" name="per_page" onchange="this.form.requestSubmit()">
                @foreach ($sizes ?? [10, 20, 50, 100] as $size)
                    <option value="{{ $size }}" @selected($pgPer === $size)>{{ $size }}</option>
                @endforeach
            </select>
            <span>per page</span>
        </form>

        @if ($pgLast > 1)
            <div class="zz-pg__pages">
                @if ($paginator->onFirstPage())
                    <span class="zz-pg__btn is-off" aria-disabled="true">‹ <span class="zz-pg__word">Previous</span></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="zz-pg__btn" rel="prev">‹ <span class="zz-pg__word">Previous</span></a>
                @endif

                @foreach ($pgPages as $i => $page)
                    @if ($i > 0 && $page - $pgPages[$i - 1] > 1)
                        <span class="zz-pg__gap">…</span>
                    @endif
                    @if ($page === $pgCurrent)
                        <span class="zz-pg__btn is-on" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="zz-pg__btn zz-pg__num">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="zz-pg__btn" rel="next"><span class="zz-pg__word">Next</span> ›</a>
                @else
                    <span class="zz-pg__btn is-off" aria-disabled="true"><span class="zz-pg__word">Next</span> ›</span>
                @endif
            </div>
        @endif
    </nav>

    @once
        <style>
            .zz-pg { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1.25rem; margin-top: 1.25rem; font-size: 13px; color: #64748b; }
            .zz-pg__info strong { color: #0e0f12; font-weight: 600; }
            .zz-pg__per { display: flex; align-items: center; gap: .4rem; }
            .zz-pg__per select { height: 32px; padding: 0 1.6rem 0 .6rem; border: 1px solid #e2e8f0; border-radius: 6px; background-color: #fff; color: #0e0f12; font-size: 13px; }
            .zz-pg__pages { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem; margin-left: auto; }
            .zz-pg__btn { display: inline-flex; align-items: center; justify-content: center; gap: .25rem; min-width: 34px; height: 34px; padding: 0 .7rem; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; color: #0e0f12; font-weight: 600; text-decoration: none; transition: border-color .15s, background .15s; }
            a.zz-pg__btn:hover { border-color: #e2b230; background: #fffbea; }
            .zz-pg__btn.is-on { background: #0e0f12; border-color: #0e0f12; color: #fff; }
            .zz-pg__btn.is-off { color: #cbd5e1; cursor: not-allowed; }
            .zz-pg__gap { padding: 0 .2rem; color: #94a3b8; }
            @media (max-width: 639px) {
                .zz-pg__pages { width: 100%; margin-left: 0; justify-content: space-between; }
                .zz-pg__num { display: none; }
                .zz-pg__word { display: inline; }
            }
        </style>
    @endonce
@endif
