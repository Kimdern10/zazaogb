@php
    use App\Http\Controllers\Admin\TrashController;
@endphp
<x-layouts::app :title="__('Trash')">
    @include('admin.partials.page-header', [
        'heading' => 'Trash',
        'subheading' => 'Deleted products, news, enquiries and gallery photos stay here until you restore them or delete them for good.',
    ])

    @include('admin.partials.status')

    <div x-data="{ tab: @js($tab) }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
                <button type="button" x-on:click="tab = 'all'" class="rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition" :class="tab === 'all' ? 'bg-brand-400 text-ink ring-brand-400' : 'bg-white text-slate-600 ring-line hover:text-ink'">All <span class="text-xs opacity-70">{{ $total }}</span></button>
                @foreach ($groups as $group)
                    <button type="button" x-on:click="tab = @js($group['key'])" class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-sm font-semibold ring-1 transition" :class="tab === @js($group['key']) ? 'bg-brand-400 text-ink ring-brand-400' : 'bg-white text-slate-600 ring-line hover:text-ink'">
                        <x-svg-icon :name="$group['icon']" class="size-4" /> {{ $group['label'] }} <span class="text-xs opacity-70">{{ $group['items']->count() }}</span>
                    </button>
                @endforeach
            </div>
            @if ($total)
                <form method="POST" action="{{ route('admin.trash.empty') }}"
                      data-confirm="Everything in the Trash will be deleted for good, including uploaded photos. This cannot be undone."
                      data-confirm-title="Empty the Trash?" data-confirm-button="Yes, empty it">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn-danger"><x-svg-icon name="trash" class="size-4" /> Empty Trash</button>
                </form>
            @endif
        </div>

        @if ($total === 0)
            <div class="adm-card px-6 py-20 text-center">
                <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-brand-50 text-ink ring-1 ring-brand-200"><x-svg-icon name="trash" class="size-8" /></span>
                <p class="mt-5 text-lg font-semibold text-ink">The Trash is empty</p>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">When you delete a product, article, enquiry or gallery photo it comes here first, so nothing is lost by mistake.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($groups as $group)
                    @continue($group['items']->isEmpty())
                    <section class="adm-card overflow-hidden" x-show="tab === 'all' || tab === @js($group['key'])" x-data="{ shown: 10 }">
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                            <span class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-svg-icon :name="$group['icon']" class="size-5" /></span>
                            <h2 class="font-semibold text-ink">{{ $group['label'] }}</h2>
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-500">{{ $group['items']->count() }}</span>
                        </div>
                        <ul class="divide-y divide-slate-100">
                            @foreach ($group['items'] as $itemIndex => $item)
                                @php
                                    $itemTitle = match ($group['key']) {
                                        'products' => $item->name,
                                        'posts' => $item->title,
                                        'enquiries' => $item->name.($item->company ? ' · '.$item->company : ''),
                                        default => $item->caption ?: 'Gallery photo',
                                    };
                                    $itemSub = match ($group['key']) {
                                        'products' => '/metals-and-minerals/'.$item->slug,
                                        'posts' => '/news/'.$item->slug,
                                        'enquiries' => \Illuminate\Support\Str::limit($item->message, 90),
                                        default => '',
                                    };
                                    $thumb = match ($group['key']) {
                                        'products' => $item->image ? asset($item->image) : null,
                                        'posts' => $item->image ? asset($item->image) : null,
                                        'gallery' => $item->url(),
                                        default => null,
                                    };
                                @endphp
                                <li class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center" @if ($itemIndex >= 10) x-cloak @endif x-show="{{ $itemIndex }} < shown">
                                    <div class="flex min-w-0 flex-1 items-center gap-3">
                                        @if ($thumb)
                                            <img src="{{ $thumb }}" alt="" class="size-12 shrink-0 rounded-md object-cover opacity-80 ring-1 ring-slate-200">
                                        @else
                                            <span class="flex size-12 shrink-0 items-center justify-center rounded-md bg-slate-100 text-slate-400"><x-svg-icon :name="$group['icon']" class="size-5" /></span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-ink">{{ $itemTitle }}</p>
                                            <p class="truncate text-xs text-slate-400">
                                                @if ($itemSub){{ $itemSub }} · @endif
                                                Deleted {{ $item->deleted_at?->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 gap-2">
                                        <form method="POST" action="{{ route('admin.trash.restore', [$group['key'], $item->getKey()]) }}">
                                            @csrf
                                            <button type="submit" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="arrow-left" class="size-4" /> Restore</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.trash.destroy', [$group['key'], $item->getKey()]) }}"
                                              data-confirm="{{ TrashController::title($group['key'], $item) }} will be deleted for good{{ in_array($group['key'], ['products', 'posts', 'gallery']) ? ', together with its uploaded photo' : '' }}. This cannot be undone."
                                              data-confirm-title="Delete for good?" data-confirm-button="Delete for good">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn-danger adm-btn-sm"><x-svg-icon name="trash" class="size-4" /> Delete for good</button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        @if ($group['items']->count() > 10)
                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-3 text-sm text-slate-500">
                                <span>Showing <strong class="text-ink" x-text="Math.min(shown, {{ $group['items']->count() }})">10</strong> of <strong class="text-ink">{{ $group['items']->count() }}</strong></span>
                                <span class="flex gap-2">
                                    <button type="button" class="adm-btn-secondary adm-btn-sm" x-show="shown < {{ $group['items']->count() }}" x-on:click="shown += 10">Show 10 more</button>
                                    <button type="button" class="adm-btn-secondary adm-btn-sm" x-show="shown < {{ $group['items']->count() }}" x-on:click="shown = {{ $group['items']->count() }}">Show all</button>
                                    <button type="button" class="adm-btn-secondary adm-btn-sm" x-show="shown > 10" x-cloak x-on:click="shown = 10">Show less</button>
                                </span>
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
