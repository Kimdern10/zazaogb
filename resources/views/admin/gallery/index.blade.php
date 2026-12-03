<x-layouts::app :title="__('Gallery')">
    @include('admin.partials.page-header', [
        'heading' => 'Gallery',
        'trash' => 'gallery',
        'subheading' => 'Photos shown on the Gallery page of your website. Lower order numbers appear first.',
    ])

    @include('admin.partials.status')

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="adm-card mb-8 p-6"
          x-data="{ files: [] }">
        @csrf
        <h2 class="font-semibold text-ink">Add photos</h2>
        <div class="mt-4 grid gap-4 lg:grid-cols-3">
            <label class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-md border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center transition hover:border-brand-400 lg:col-span-2">
                <x-svg-icon name="photo" class="size-8 text-slate-400" />
                <span class="text-sm font-bold text-ink" x-text="files.length ? files.length + (files.length === 1 ? ' photo chosen' : ' photos chosen') : 'Click to choose photos'">Click to choose photos</span>
                <span class="text-xs text-slate-500">You can pick several at once. JPG, PNG or WebP, up to 8 MB each.</span>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="files = Array.from($event.target.files)">
            </label>
            <div class="flex flex-col gap-3">
                <div>
                    <label for="caption" class="adm-label">Caption (optional)</label>
                    <input id="caption" name="caption" maxlength="200" placeholder="e.g. Copper cathode inspection" class="adm-input">
                    <p class="adm-help">Used for every photo in this upload. You can change each one later.</p>
                </div>
                <button type="submit" class="adm-btn-primary mt-auto">Upload to gallery</button>
            </div>
        </div>
        @error('photos')<p class="adm-error">{{ $message }}</p>@enderror
        @error('photos.*')<p class="adm-error">{{ $message }}</p>@enderror
    </form>

    @if ($images->isEmpty())
        <div class="adm-card px-6 py-16 text-center">
            <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="photo" class="size-7" /></span>
            <p class="mt-4 font-bold text-ink">No gallery photos yet</p>
            <p class="mt-1 text-sm text-slate-500">The Gallery page shows a short "coming soon" note until you add some.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($images as $image)
                <div class="adm-card overflow-hidden">
                    <img src="{{ $image->url() }}" alt="" class="aspect-[4/3] w-full object-cover">
                    <form method="POST" action="{{ route('admin.gallery.update', $image) }}" class="space-y-2 p-3">
                        @csrf
                        @method('PUT')
                        <input name="caption" value="{{ $image->caption }}" maxlength="200" placeholder="Caption" class="adm-input py-2 text-xs">
                        <div class="flex items-center gap-2">
                            <input type="number" name="sort_order" value="{{ $image->sort_order }}" min="0" class="adm-input w-20 py-2 text-xs" title="Order">
                            <button type="submit" class="adm-btn-secondary adm-btn-sm flex-1">Save</button>
                            <button type="submit" form="delete-image-{{ $image->id }}" class="adm-btn-danger adm-btn-sm" title="Delete"><x-svg-icon name="trash" class="size-4" /></button>
                        </div>
                    </form>
                    <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.gallery.destroy', $image) }}" data-confirm="The photo will move to the Trash. You can restore it from there." data-confirm-title="Delete this photo?">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @endforeach
        </div>

        @include('admin.partials.pagination', ['paginator' => $images, 'label' => 'photos', 'sizes' => [12, 24, 48, 96]])
    @endif
</x-layouts::app>
