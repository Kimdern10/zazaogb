<x-layouts::app :title="__('Subscribers')">
    @include('admin.partials.page-header', [
        'heading' => 'Subscribers',
        'subheading' => 'People who signed up to your newsletter at the bottom of the website.',
        'actions' => $counts['active'] ? '<a href="'.route('admin.subscribers.export').'" download data-full-reload class="adm-btn-secondary"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg> Download (Excel)</a>' : null,
    ])

    @include('admin.partials.status')

    @if (! \App\Models\Plugin::active('newsletter'))
        <div class="adm-card mb-6 flex flex-wrap items-center justify-between gap-4 p-5 text-sm text-amber-800">
            <p>The Newsletter Signup plugin is switched off, so the sign-up box is not on the website.</p>
            <a href="{{ route('admin.plugins.edit', 'newsletter') }}" class="adm-btn-primary">Switch it on</a>
        </div>
    @endif

    <div class="mb-6 grid grid-cols-3 gap-3">
        @foreach ([['Subscribed', $counts['active']], ['New this month', $counts['month']], ['Unsubscribed', $counts['unsubscribed']]] as [$label, $number])
            <div class="adm-card p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold text-ink">{{ number_format($number) }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.subscribers.index') }}" class="adm-card mb-6 grid gap-3 p-4 sm:grid-cols-[1fr_auto_auto]">
        <div class="relative">
            <x-svg-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Search by email..." class="adm-input pl-9">
        </div>
        <select name="status" class="adm-input" onchange="this.form.requestSubmit()">
            <option value="active" @selected($status === 'active')>Subscribed</option>
            <option value="unsubscribed" @selected($status === 'unsubscribed')>Unsubscribed</option>
            <option value="all" @selected($status === 'all')>Everyone</option>
        </select>
        <button type="submit" class="adm-btn-primary">Search</button>
    </form>

    <div class="adm-card overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @forelse ($subscribers as $subscriber)
                <li class="flex items-center gap-4 px-5 py-4 sm:px-6">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full {{ $subscriber->unsubscribed_at ? 'bg-slate-100 text-slate-400' : 'bg-brand-400 text-ink' }} text-sm font-semibold">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($subscriber->email, 0, 1)) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <a href="mailto:{{ $subscriber->email }}" class="block truncate text-sm font-semibold text-ink hover:underline">{{ $subscriber->email }}</a>
                        <span class="mt-0.5 block text-xs text-slate-500">
                            Signed up {{ $subscriber->created_at?->format('d M Y, H:i') }}@if ($subscriber->source) · on {{ $subscriber->source }}@endif
                            @if ($subscriber->unsubscribed_at) · <span class="font-semibold text-red-600">unsubscribed {{ $subscriber->unsubscribed_at->format('d M Y') }}</span>@endif
                        </span>
                    </span>
                    <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" data-confirm="Remove {{ $subscriber->email }} from the list? This cannot be undone." data-confirm-title="Remove subscriber?" data-confirm-button="Remove">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn-secondary adm-btn-sm" title="Remove"><x-svg-icon name="trash" class="size-4" /><span class="hidden sm:inline">Remove</span></button>
                    </form>
                </li>
            @empty
                <li class="px-6 py-20 text-center">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="mail" class="size-7" /></span>
                    <p class="mt-4 font-bold text-ink">{{ $search !== '' ? 'No one matches that search' : 'No subscribers yet' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $search !== '' ? 'Try another email address.' : 'When visitors sign up at the bottom of the website, they appear here.' }}</p>
                </li>
            @endforelse
        </ul>
    </div>

    @include('admin.partials.pagination', ['paginator' => $subscribers, 'label' => 'subscribers'])
</x-layouts::app>
