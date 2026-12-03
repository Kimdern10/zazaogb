<x-layouts::app :title="__('Enquiries')">
    @include('admin.partials.page-header', [
        'heading' => 'Enquiries',
        'trash' => 'enquiries',
        'subheading' => 'Messages sent through the enquiry form on your website.',
        'actions' => $enquiries->total() ? '<button type="button" class="adm-btn-secondary" x-data x-on:click="$dispatch(\'open-export\')"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg> Download (Excel)</button>' : null,
    ])

    <div x-data="{ open: false }" x-on:open-export.window="open = ! open" x-show="open" x-collapse x-cloak class="mb-6">
        <form method="GET" action="{{ route('admin.enquiries.export') }}" data-full-reload class="adm-card flex flex-col gap-4 p-5 sm:flex-row sm:items-end">
            <div class="flex-1">
                <p class="font-semibold text-ink">Download enquiries</p>
                <p class="mt-1 text-sm text-slate-500">A CSV file that opens in Excel, Google Sheets or Numbers. Leave the dates empty to download everything.</p>
            </div>
            <label class="block"><span class="adm-label">From</span><input type="date" name="from" class="adm-input"></label>
            <label class="block"><span class="adm-label">To</span><input type="date" name="to" class="adm-input"></label>
            <button type="submit" class="adm-btn-primary">Download</button>
        </form>
    </div>

    @include('admin.partials.status')

    <div class="adm-card overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @forelse ($enquiries as $enquiry)
                <li>
                    <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="flex items-start gap-4 px-6 py-5 transition hover:bg-slate-50 {{ $enquiry->is_read ? '' : 'bg-brand-50/40' }}">
                        <span class="relative flex size-11 shrink-0 items-center justify-center rounded-full {{ $enquiry->is_read ? 'bg-slate-100 text-slate-500' : 'bg-brand-400 text-ink' }} text-sm font-semibold">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($enquiry->name, 0, 1)) }}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span class="text-sm {{ $enquiry->is_read ? 'font-semibold text-slate-700' : 'font-semibold text-ink' }}">{{ $enquiry->name }}</span>
                                <span class="text-xs text-slate-400">{{ $enquiry->company }} · {{ $enquiry->email }}</span>
                                @unless ($enquiry->is_read)<span class="rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-semibold uppercase text-ink">New</span>@endunless
                            </span>
                            <span class="mt-1 block text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($enquiry->message, 160) }}</span>
                        </span>
                        <span class="hidden shrink-0 text-right sm:block">
                            @if ($enquiry->product)<span class="block rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-bold text-ink">{{ $enquiry->product }}</span>@endif
                            <span class="mt-1.5 block text-xs text-slate-400">{{ $enquiry->created_at->format('d M Y, H:i') }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="px-6 py-20 text-center">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="inbox" class="size-7" /></span>
                    <p class="mt-4 font-bold text-ink">No enquiries yet</p>
                    <p class="mt-1 text-sm text-slate-500">When visitors send the enquiry form, their messages appear here.</p>
                </li>
            @endforelse
        </ul>
    </div>

    @include('admin.partials.pagination', ['paginator' => $enquiries, 'label' => 'enquiries'])
</x-layouts::app>
