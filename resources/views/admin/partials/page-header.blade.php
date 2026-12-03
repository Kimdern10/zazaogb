{{-- Admin page heading. Needs $heading; optional $subheading, $back (url). Put buttons in $actions (HTML); $trash adds a Trash button (products, posts, enquiries, gallery). --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        @isset($back)
            <a href="{{ $back }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-ink">
                <x-svg-icon name="arrow-left" class="size-4" /> Back
            </a>
        @endisset
        <h1 class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">{{ $heading }}</h1>
        @isset($subheading)
            <p class="mt-1 max-w-3xl text-sm leading-relaxed text-slate-500">{{ $subheading }}</p>
        @endisset
    </div>
    @if (isset($actions) || isset($trash))
        <div class="flex flex-wrap gap-2">
            @isset($trash)
                @php $trashCount = \App\Http\Controllers\Admin\TrashController::count($trash); @endphp
                <a href="{{ route('admin.trash.index', ['type' => $trash]) }}" class="adm-btn-secondary" title="Deleted items">
                    <x-svg-icon name="trash" class="size-4" /> Trash
                    @if ($trashCount)<span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[11px] font-bold text-slate-600">{{ $trashCount }}</span>@endif
                </a>
            @endisset
            {!! $actions ?? '' !!}
        </div>
    @endif
</div>
