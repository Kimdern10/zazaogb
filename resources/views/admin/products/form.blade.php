@php $editing = $product->exists; @endphp
<x-layouts::app :title="$editing ? 'Edit '.$product->name : 'Add product'">
    @include('admin.partials.page-header', [
        'heading' => $editing ? 'Edit '.$product->name : 'Add a product',
        'subheading' => 'This information appears on the product page of your website.',
        'back' => route('admin.products.index'),
    ])

    @include('admin.partials.status')

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
          class="grid gap-6 lg:grid-cols-3"
          x-data="{ name: @js(old('name', $product->name)), slug: @js(old('slug', $product->slug)), preview: @js($product->image ? $product->imageUrl() : null), removed: false }">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-2">
            <div class="adm-card space-y-5 p-6">
                <h2 class="font-semibold text-ink">Basic details</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="adm-label">Product name <span class="text-red-500">*</span></label>
                        <input id="name" name="name" x-model="name" required class="adm-input">
                        @error('name')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="adm-label">Web address</label>
                        <div class="flex rounded-lg shadow-xs">
                            <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-3 text-xs text-slate-500">/metals-and-minerals/</span>
                            <input id="slug" name="slug" x-model="slug" :placeholder="name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')" class="adm-input rounded-l-none">
                        </div>
                        <p class="adm-help">Leave empty to create it from the name.</p>
                    </div>
                </div>
                <div>
                    <label for="summary" class="adm-label">Short summary</label>
                    <input id="summary" name="summary" value="{{ old('summary', $product->summary) }}" maxlength="300" class="adm-input">
                    <p class="adm-help">One line shown on product cards (up to 300 characters).</p>
                </div>
                <div>
                    <label for="description" class="adm-label">Description</label>
                    <textarea id="description" name="description" rows="8" class="adm-input" data-editor data-editor-height="300" placeholder="Describe this product...">{{ old('description', $product->description) }}</textarea>
                    <p class="adm-help">Use the toolbar for headings, bold text, lists and links.</p>
                </div>
            </div>

            <div class="adm-card space-y-5 p-6">
                <h2 class="font-semibold text-ink">Specifications</h2>
                <div>
                    <label for="characteristics" class="adm-label">Key characteristics</label>
                    <textarea id="characteristics" name="characteristics" rows="3" class="adm-input">{{ old('characteristics', $product->characteristics) }}</textarea>
                    <p class="adm-help">Separate items with • or put each on a new line. Example: Lightweight • High Strength</p>
                </div>
                <div>
                    <label for="applications" class="adm-label">Major applications</label>
                    <textarea id="applications" name="applications" rows="3" class="adm-input">{{ old('applications', $product->applications) }}</textarea>
                    <p class="adm-help">Separate items with • or put each on a new line.</p>
                </div>
                <div>
                    <label for="sourcing" class="adm-label">Sourcing</label>
                    <textarea id="sourcing" name="sourcing" rows="3" class="adm-input">{{ old('sourcing', $product->sourcing) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="adm-card space-y-5 p-6">
                <h2 class="font-semibold text-ink">Publishing</h2>
                <label class="flex cursor-pointer items-center justify-between gap-4 rounded-md bg-slate-50 p-4 ring-1 ring-slate-200/70"
                       x-data="{ on: @js((bool) old('is_published', $product->is_published)) }">
                    <span><span class="block text-sm font-bold text-ink">Show on website</span><span class="text-xs text-slate-500">Hidden products are only visible here</span></span>
                    <input type="hidden" name="is_published" :value="on ? 1 : 0">
                    <button type="button" x-on:click="on = ! on" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="on ? 'bg-brand-400' : 'bg-slate-300'" role="switch" :aria-checked="on">
                        <span class="absolute top-0.5 size-5 rounded-full bg-white shadow transition-all" :class="on ? 'left-[1.375rem]' : 'left-0.5'"></span>
                    </button>
                </label>
                <div>
                    <label for="category" class="adm-label">Group</label>
                    <select id="category" name="category" class="adm-input">
                        <option value="">No group</option>
                        @foreach (\App\Models\Product::categories() as $categoryKey => $categoryLabel)
                            <option value="{{ $categoryKey }}" @selected(old('category', $product->category) === $categoryKey)>{{ $categoryLabel }}</option>
                        @endforeach
                    </select>
                    <p class="adm-help">Used for the filter buttons on the website.</p>
                </div>
                <div>
                    <label for="sort_order" class="adm-label">Display order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order) }}" class="adm-input">
                </div>
            </div>

            <div class="adm-card space-y-4 p-6">
                <h2 class="font-semibold text-ink">Photo</h2>
                <label class="group relative flex aspect-[4/3] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-md border-2 border-dashed border-slate-300 bg-slate-50 text-center transition hover:border-brand-400 hover:bg-brand-50/40">
                    <template x-if="preview && ! removed">
                        <img :src="preview" alt="" class="absolute inset-0 size-full object-cover">
                    </template>
                    <span class="relative flex flex-col items-center gap-2 rounded-md px-4 py-3" :class="preview && ! removed ? 'bg-white/90 shadow opacity-0 group-hover:opacity-100 transition' : ''">
                        <x-svg-icon name="photo" class="size-8 text-slate-400" />
                        <span class="text-sm font-bold text-ink">Click to upload a photo</span>
                        <span class="text-xs text-slate-500">JPG, PNG or WEBP, up to 5 MB</span>
                    </span>
                    <input type="file" name="image" accept="image/*" class="sr-only"
                           x-on:change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); removed = false }">
                </label>
                @error('image')<p class="adm-error">{{ $message }}</p>@enderror
                @if ($product->image)
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remove_image" value="1" x-model="removed" class="size-4 rounded border-slate-300 accent-[var(--color-brand-600)]"> Remove current photo
                    </label>
                @endif
                <p class="text-xs text-slate-500">Without your own photo, a free stock photo is shown on the website.</p>
            </div>

            <div class="adm-card space-y-4 p-6" x-data="{ file: '', removed: false }">
                <div>
                    <h2 class="font-semibold text-ink">Spec sheet (PDF)</h2>
                    <p class="mt-1 text-xs text-slate-500">Buyers can download it from the product page. Optional.</p>
                </div>
                @if ($product->spec_sheet)
                    <div class="flex items-center gap-3 rounded-md bg-slate-50 p-3 ring-1 ring-slate-200/70" :class="removed && 'opacity-50 line-through'">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded bg-red-50 text-[10px] font-bold text-red-600">PDF</span>
                        <a href="{{ asset($product->spec_sheet) }}" target="_blank" rel="noopener" class="min-w-0 flex-1 truncate text-sm font-semibold text-ink hover:underline">{{ basename($product->spec_sheet) }}</a>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remove_spec_sheet" value="1" x-model="removed" class="size-4 rounded border-slate-300 accent-[var(--color-brand-600)]"> Remove this spec sheet
                    </label>
                @endif
                <label class="flex cursor-pointer items-center gap-3 rounded-md border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-4 transition hover:border-brand-400 hover:bg-brand-50/40">
                    <x-svg-icon name="document" class="size-6 shrink-0 text-slate-400" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-bold text-ink" x-text="file || @js($product->spec_sheet ? 'Replace with a new PDF' : 'Click to upload a PDF')"></span>
                        <span class="text-xs text-slate-500">PDF, up to 20 MB</span>
                    </span>
                    <input type="file" name="spec_sheet" accept="application/pdf,.pdf" class="sr-only" x-on:change="file = $event.target.files[0]?.name || ''">
                </label>
                @error('spec_sheet')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="adm-btn-primary flex-1">{{ $editing ? 'Save changes' : 'Add product' }}</button>
                <a href="{{ route('admin.products.index') }}" class="adm-btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</x-layouts::app>
