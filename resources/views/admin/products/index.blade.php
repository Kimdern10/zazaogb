<x-layouts::app :title="__('Products')">
    @include('admin.partials.page-header', [
        'heading' => 'Products',
        'trash' => 'products',
        'subheading' => 'The metals and minerals shown on your website. Lower order numbers appear first.',
        'actions' => '<a href="'.route('admin.products.create').'" class="adm-btn-primary"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Add product</a>',
    ])

    @include('admin.partials.status')

    <div class="adm-card overflow-hidden" x-data="{ q: '' }">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:w-72">
                <x-svg-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                <input type="search" x-model="q" placeholder="Search products..." class="adm-input pl-9">
            </div>
            <p class="text-sm text-slate-500">{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="adm-th">Product</th>
                        <th class="adm-th">Group</th>
                        <th class="adm-th">Status</th>
                        <th class="adm-th">Order</th>
                        <th class="adm-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-slate-50/60" x-show="! q || @js(\Illuminate\Support\Str::lower($product->name)).includes(q.toLowerCase())">
                            <td class="adm-td">
                                <div class="flex items-center gap-3">
                                    @if ($product->imageUrl())
                                        <img src="{{ $product->imageUrl() }}" alt="" class="size-11 rounded-md object-cover ring-1 ring-slate-200">
                                    @else
                                        <span class="metal-tile flex size-11 items-center justify-center rounded-md text-xs font-semibold text-white" style="--tile: {{ $product->tileColor() }}">{{ $product->symbol() }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="block truncate font-bold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $product->name }}</a>
                                        <p class="truncate text-xs text-slate-400">/metals-and-minerals/{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="adm-td text-slate-600">{{ $product->category ? $product->categoryLabel() : '—' }}</td>
                            <td class="adm-td">
                                @if ($product->is_published)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-ink"><span class="size-1.5 rounded-full bg-brand-500"></span> Published</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500"><span class="size-1.5 rounded-full bg-slate-400"></span> Hidden</span>
                                @endif
                            </td>
                            <td class="adm-td text-slate-500">{{ $product->sort_order }}</td>
                            <td class="adm-td">
                                <div class="flex justify-end gap-1.5">
                                    @if ($product->is_published)
                                        <a href="{{ route('metals.show', $product) }}" target="_blank" class="adm-btn-secondary adm-btn-sm" title="View on website"><x-svg-icon name="eye" class="size-4" /></a>
                                    @endif
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="pencil" class="size-4" /> Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="{{ $product->name }} will move to the Trash and disappear from your website. You can restore it from there." data-confirm-title="Delete this product?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn-danger adm-btn-sm" title="Delete"><x-svg-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="cube" class="size-7" /></span>
                                <p class="mt-4 font-bold text-ink">No products yet</p>
                                <a href="{{ route('admin.products.create') }}" class="adm-btn-primary mt-4">Add your first product</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
