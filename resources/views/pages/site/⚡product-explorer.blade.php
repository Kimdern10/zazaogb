<?php

use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Live search and category filter for the Metals & Minerals page.
 */
new class extends Component {
    #[Url(except: '')]
    public string $search = '';

    #[Url(as: 'group', except: 'all')]
    public string $category = 'all';

    public function setCategory(string $category): void
    {
        $this->category = array_key_exists($category, Product::categories()) ? $category : 'all';
    }

    public function clear(): void
    {
        $this->reset('search', 'category');
    }

    #[Computed]
    public function products()
    {
        $term = trim($this->search);

        return Product::query()
            ->published()
            ->when($this->category !== 'all', fn ($query) => $query->where('category', $this->category))
            ->when($term !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$term}%")
                ->orWhere('summary', 'like', "%{$term}%")
                ->orWhere('applications', 'like', "%{$term}%")
                ->orWhere('characteristics', 'like', "%{$term}%")))
            ->get();
    }

    #[Computed]
    public function counts(): array
    {
        $all = Product::menu();

        return ['all' => $all->count()] + collect(Product::categories())
            ->map(fn ($label, $key) => $all->where('category', $key)->count())
            ->all();
    }
}; ?>

<div>
    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-x-6 gap-y-2 border-b border-line" role="tablist">
            @foreach (['all' => 'All'] + \App\Models\Product::categories() as $key => $label)
                <button type="button" wire:click="setCategory('{{ $key }}')" role="tab" aria-selected="{{ $category === $key ? 'true' : 'false' }}"
                        @class([
                            '-mb-px border-b-2 py-3 text-sm font-semibold transition',
                            'border-brand-500 text-ink' => $category === $key,
                            'border-transparent text-slate-500 hover:text-ink' => $category !== $key,
                        ])>
                    {{ $label }}
                    <span @class(['ml-1 text-xs', 'text-ink' => $category === $key, 'text-slate-400' => $category !== $key])>{{ $this->counts[$key] ?? 0 }}</span>
                </button>
            @endforeach
        </div>

        <div class="relative w-full lg:w-80">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search metals, uses, specs..." class="form-input bg-white pl-10" aria-label="Search products">
            <svg wire:loading wire:target="search" class="absolute right-3.5 top-1/2 size-4 -translate-y-1/2 animate-spin text-ink" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
        </div>
    </div>

    <div class="mt-12 grid gap-x-7 gap-y-12 transition-opacity sm:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-50">
        @forelse ($this->products as $product)
            <div wire:key="product-{{ $product->id }}">
                @include('site.partials.product-card', ['product' => $product])
            </div>
        @empty
            <div class="border border-dashed border-slate-300 bg-white p-12 text-center sm:col-span-2 lg:col-span-3">
                <p class="text-xl font-semibold text-ink">No products match “{{ $search }}”.</p>
                <p class="mt-2 text-sm text-slate-500">Try another word, or send us an enquiry and we will source it for you.</p>
                <button type="button" wire:click="clear" class="btn-light mt-6">Show all products</button>
            </div>
        @endforelse
    </div>
</div>
