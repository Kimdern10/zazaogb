@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = \Illuminate\Support\Str::before(trim(auth()->user()->name), ' ') ?: auth()->user()->name;
    $last7 = $daily->slice(-7)->values();
    $kpis = [
        ['New enquiries', $unreadCount, $weekCount.' received this week', 'inbox', true, route('admin.enquiries.index')],
        ['Enquiries this month', $monthCount, $monthChange === null ? 'No enquiries last month to compare' : ($monthChange >= 0 ? '+' : '').$monthChange.'% vs last month', 'chart', false, route('admin.enquiries.index')],
        ['Products on the website', $publishedCount, $publishedCount.' of '.$productCount.' published', 'cube', true, route('admin.products.index')],
        ['Active plugins', $activePlugins, 'of '.$pluginTotal.' available', 'puzzle', false, route('admin.plugins.index')],
    ];
    $actions = [
        ['Add product', 'cube', route('admin.products.create')],
        ['Write news', 'document', route('admin.posts.create')],
        ['Upload photos', 'photo', route('admin.gallery.index')],
        ['Create plugin', 'puzzle', route('admin.plugins.create')],
        ['Edit company', 'building', route('admin.settings.edit')],
        ['View enquiries', 'inbox', route('admin.enquiries.index')],
    ];
@endphp
<x-layouts::app :title="__('Dashboard')">
    {{-- Greeting --}}
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-[#7a5b0c]">{{ $greeting }},</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-ink">{{ $firstName }}</h1>
            <p class="mt-1 text-slate-500">
                @if ($unreadCount)
                    You have <a href="{{ route('admin.enquiries.index') }}" class="font-semibold text-ink underline decoration-brand-400 decoration-2 underline-offset-4">{{ $unreadCount }} new {{ \Illuminate\Support\Str::plural('enquiry', $unreadCount) }}</a> waiting for a reply.
                @else
                    You're all caught up. No new enquiries right now.
                @endif
            </p>
        </div>
        <p class="text-slate-500">{{ now()->format('l, j F Y') }}</p>
    </div>

    @include('admin.partials.status')

    {{-- Passkey prompt: shown until this admin adds a fingerprint / Face ID passkey (hidden if the browser can't do passkeys). --}}
    @if (\Laravel\Fortify\Features::canManagePasskeys() && auth()->user()->passkeys()->doesntExist())
        <div x-data="{ show: false }"
             x-init="show = !! (window.PublicKeyCredential) && localStorage.getItem('zaza-passkey-later') !== '1'"
             x-show="show" x-cloak
             class="adm-card mb-6 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between" style="border-left: 4px solid var(--color-brand-400, #e2b230)">
            <div class="flex items-start gap-4">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-[10px] bg-ink text-brand-400">
                    <x-svg-icon name="shield" class="size-5" />
                </span>
                <div>
                    <p class="font-semibold text-ink">Sign in with your fingerprint or Face ID</p>
                    <p class="mt-0.5 text-slate-500">Add a passkey to this device so you can log in without typing your password. It is faster and safer.</p>
                </div>
            </div>
            <div class="flex shrink-0 gap-2">
                <a href="{{ route('security.edit') }}#passkeys" class="ah-btn ah-btn--brand">Set it up</a>
                <button type="button" class="ah-btn ah-btn--ghost"
                        x-on:click="localStorage.setItem('zaza-passkey-later', '1'); show = false">Later</button>
            </div>
        </div>
    @endif

    {{-- Key numbers --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        @foreach ($kpis as $k => [$label, $value, $sub, $icon, $yellow, $url])
            <a href="{{ $url }}" class="adm-card group block p-4 transition sm:p-5 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <span @class(['flex size-10 items-center justify-center rounded-[10px]', 'bg-brand-400 text-ink' => $yellow, 'bg-ink text-brand-400' => ! $yellow])>
                        <x-svg-icon :name="$icon" class="size-5" />
                    </span>
                    @if ($k === 0)
                        @php $max7 = max(1, $last7->max('count')); @endphp
                        <span class="flex h-7 items-end gap-[3px]" aria-hidden="true">
                            @foreach ($last7 as $d => $day)
                                <span @class(['w-[5px] rounded-sm', 'bg-brand-400' => $d === 6, 'bg-brand-200' => $d !== 6]) style="height: {{ max(12, round($day['count'] / $max7 * 100)) }}%"></span>
                            @endforeach
                        </span>
                    @else
                        <x-svg-icon name="arrow-up-right" class="size-4 text-slate-300 transition group-hover:text-ink" />
                    @endif
                </div>
                <p class="mt-4 font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-0.5 text-3xl font-semibold tracking-tight text-ink">{{ $value }}</p>
                <p @class(['mt-1 text-xs font-semibold', 'text-emerald-700' => $k === 1 && $monthChange !== null && $monthChange >= 0, 'text-red-600' => $k === 1 && $monthChange !== null && $monthChange < 0, 'text-slate-400' => $k !== 1 || $monthChange === null])>{{ $sub }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        {{-- Enquiries chart --}}
        <div class="adm-card p-5 lg:col-span-2" x-data="{ range: 30 }">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-[15px] font-semibold text-ink">Enquiries</h2>
                    <p class="text-xs text-slate-400"><span x-text="range === 7 ? '{{ $last7->sum('count') }}' : '{{ $daily->sum('count') }}'"></span> in the last <span x-text="range"></span> days</p>
                </div>
                <div class="flex overflow-hidden rounded-lg border border-line text-xs font-semibold">
                    <button type="button" x-on:click="range = 7" class="px-3 py-1.5 transition" :class="range === 7 ? 'bg-ink text-white' : 'text-slate-500 hover:text-ink'">7 days</button>
                    <button type="button" x-on:click="range = 30" class="px-3 py-1.5 transition" :class="range === 30 ? 'bg-ink text-white' : 'text-slate-500 hover:text-ink'">30 days</button>
                </div>
            </div>
            @php $maxDay = max(1, $daily->max('count')); @endphp
            <div class="mt-5 flex h-48 items-end gap-1 border-b border-slate-100 pb-px sm:gap-1.5">
                @foreach ($daily as $i => $day)
                    <div class="group relative flex h-full flex-1 items-end" x-show="range === 30 || {{ $i }} >= 23">
                        <div @class(['w-full rounded-t transition', 'bg-brand-400' => $i === 29, 'bg-brand-200 group-hover:bg-brand-400' => $i !== 29])
                             style="height: {{ $day['count'] ? max(4, round($day['count'] / $maxDay * 100)) : 1.5 }}%"></div>
                        <span class="pointer-events-none absolute -top-8 left-1/2 z-10 hidden -translate-x-1/2 whitespace-nowrap rounded-md bg-ink px-2 py-1 text-[11px] font-semibold text-white group-hover:block">{{ $day['label'] }}: {{ $day['count'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[11px] text-slate-400">
                <span x-text="range === 7 ? '{{ $last7->first()['label'] }}' : '{{ $daily->first()['label'] }}'"></span>
                <span>Today</span>
            </div>
            @if ($daily->sum('count') === 0)
                <p class="mt-3 text-center text-xs text-slate-400">No enquiries in the last 30 days yet. The bars fill in as enquiries arrive.</p>
            @endif
        </div>

        {{-- Quick actions --}}
        <div class="adm-card p-5">
            <h2 class="text-[15px] font-semibold text-ink">Quick actions</h2>
            <div class="mt-4 grid grid-cols-2 gap-2.5">
                @foreach ($actions as [$actionLabel, $actionIcon, $actionUrl])
                    <a href="{{ $actionUrl }}" class="group flex flex-col gap-3 rounded-[10px] border border-line p-3.5 font-semibold text-ink transition hover:border-brand-400 hover:bg-brand-50">
                        <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 ring-1 ring-brand-200 transition group-hover:bg-brand-400"><x-svg-icon :name="$actionIcon" class="size-4 text-ink" /></span>
                        {{ $actionLabel }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        {{-- Latest enquiries --}}
        <div class="adm-card overflow-hidden lg:col-span-2">
            <div class="flex items-center justify-between px-5 py-3.5">
                <h2 class="text-sm font-semibold text-ink">Latest enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 transition hover:text-ink">View all <x-svg-icon name="arrow-right" class="size-3.5" /></a>
            </div>
            @if ($recentEnquiries->isEmpty())
                <div class="border-t border-slate-100 px-6 py-14 text-center">
                    <span class="mx-auto flex size-12 items-center justify-center rounded-lg bg-paper text-slate-400"><x-svg-icon name="inbox" class="size-6" /></span>
                    <p class="mt-3 font-semibold text-ink">No enquiries yet</p>
                    <p class="mt-1 text-sm text-slate-500">They appear here when visitors use the enquiry form on your website.</p>
                </div>
            @else
                <table class="w-full table-fixed text-[13px]">
                    <thead>
                        <tr class="border-y border-slate-100 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-2 font-semibold">From</th>
                            <th class="hidden w-[34%] px-3 py-2 font-semibold sm:table-cell">Product</th>
                            <th class="hidden w-24 px-3 py-2 font-semibold md:table-cell">Received</th>
                            <th class="w-20 px-5 py-2 text-right font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentEnquiries as $enquiry)
                            @php $where = collect([$enquiry->company, $enquiry->country])->filter()->implode(' · '); @endphp
                            <tr class="group cursor-pointer transition-colors hover:bg-slate-50" onclick="window.Livewire?.navigate ? Livewire.navigate('{{ route('admin.enquiries.show', $enquiry) }}') : (location = '{{ route('admin.enquiries.show', $enquiry) }}')">
                                <td class="px-5 py-2.5">
                                    <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="block min-w-0">
                                        <span @class(['block truncate text-ink', 'font-semibold' => ! $enquiry->is_read, 'font-medium' => $enquiry->is_read])>{{ $enquiry->name }}</span>
                                        <span class="block truncate text-xs text-slate-400">{{ $where ?: $enquiry->email }}</span>
                                    </a>
                                </td>
                                <td class="hidden truncate px-3 py-2.5 text-slate-600 sm:table-cell">{{ $enquiry->product ?: '—' }}</td>
                                <td class="hidden whitespace-nowrap px-3 py-2.5 text-slate-400 md:table-cell" title="{{ $enquiry->created_at->format('j M Y, g:i a') }}">{{ $enquiry->created_at->diffForHumans(null, true, true) }} ago</td>
                                <td class="whitespace-nowrap px-5 py-2.5 text-right">
                                    @if ($enquiry->is_read)
                                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-400"><span class="size-1.5 rounded-full bg-slate-300"></span>Read</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink"><span class="size-1.5 rounded-full bg-brand-500"></span>New</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Website status --}}
        <div class="adm-card p-5">
            <h2 class="text-[15px] font-semibold text-ink">Website status</h2>
            <ul class="mt-2 divide-y divide-slate-100">
                <li class="flex items-center justify-between py-2.5">
                    <span class="flex items-center gap-2"><span @class(['size-2 rounded-full', 'bg-emerald-500' => $status['live'], 'bg-amber-500' => ! $status['live']])></span> Website</span>
                    <a href="{{ route('admin.plugins.edit', 'coming-soon') }}" class="font-semibold text-ink">{{ $status['live'] ? 'Live' : 'Coming-soon mode' }}</a>
                </li>
                <li class="flex items-center justify-between py-2.5"><span>Theme</span><span class="font-semibold text-ink">{{ $status['theme'] }}</span></li>
                <li class="flex items-center justify-between py-2.5"><span>Top of home page</span><a href="{{ route('admin.settings.edit') }}" class="font-semibold text-ink">{{ $status['topOfHome'] }}</a></li>
                <li class="flex items-center justify-between py-2.5"><span>News articles</span><a href="{{ route('admin.posts.index') }}" class="font-semibold text-ink">{{ $status['posts'] === null ? 'Run migrate' : $status['posts'].' published' }}</a></li>
                <li class="flex items-center justify-between py-2.5"><span>Gallery photos</span><a href="{{ route('admin.gallery.index') }}" class="font-semibold text-ink">{{ $status['gallery'] ?? 'Run migrate' }}</a></li>
                <li class="flex items-center justify-between py-2.5"><span>Own photos uploaded</span><a href="{{ route('admin.settings.edit') }}" class="font-semibold text-ink">{{ $status['ownPhotos'] }} of {{ $status['photoTotal'] }}</a></li>
                <li class="flex items-center justify-between py-2.5"><span>Company profile PDF</span><a href="{{ route('admin.settings.edit') }}" class="font-semibold text-ink">{{ $status['profile'] ? 'Uploaded' : 'Not yet' }}</a></li>
            </ul>
        </div>
    </div>
</x-layouts::app>
