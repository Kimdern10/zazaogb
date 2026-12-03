@php $editing = $post->exists; @endphp
<x-layouts::app :title="$editing ? 'Edit article' : 'Write an article'">
    @include('admin.partials.page-header', [
        'heading' => $editing ? 'Edit article' : 'Write an article',
        'subheading' => 'News and market updates appear on the News page and on your home page.',
        'back' => route('admin.posts.index'),
    ])

    @include('admin.partials.status')

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          class="grid gap-6 lg:grid-cols-3"
          x-data="{ title: @js(old('title', $post->title)), slug: @js(old('slug', $post->slug)), preview: @js($post->image ? $post->imageUrl() : null), removed: false }">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-2">
            <div class="adm-card space-y-5 p-6">
                <div>
                    <label for="title" class="adm-label">Title <span class="text-red-500">*</span></label>
                    <input id="title" name="title" x-model="title" required maxlength="200" class="adm-input text-base">
                    @error('title')<p class="adm-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="adm-label">Web address</label>
                    <div class="flex">
                        <span class="inline-flex items-center rounded-l-md border border-r-0 border-slate-300 bg-slate-50 px-3 text-xs text-slate-500">/news/</span>
                        <input id="slug" name="slug" x-model="slug" :placeholder="(title || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')" class="adm-input rounded-l-none">
                    </div>
                    <p class="adm-help">Leave empty to create it from the title.</p>
                    @error('slug')<p class="adm-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="excerpt" class="adm-label">Short summary</label>
                    <textarea id="excerpt" name="excerpt" rows="2" maxlength="400" class="adm-input">{{ old('excerpt', $post->excerpt) }}</textarea>
                    <p class="adm-help">Shown on the news cards (up to 400 characters).</p>
                </div>
                <div>
                    <label for="body" class="adm-label">Article</label>
                    <textarea id="body" name="body" rows="16" class="adm-input" data-editor data-editor-height="420" placeholder="Write your article...">{{ old('body', $post->body) }}</textarea>
                    <p class="adm-help">Use the toolbar for headings, bold text, lists, quotes and links.</p>
                    @error('body')<p class="adm-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="adm-card space-y-5 p-6">
                <h2 class="font-semibold text-ink">Publishing</h2>
                <label class="flex cursor-pointer items-center justify-between gap-4 rounded-md bg-slate-50 p-4 ring-1 ring-slate-200/70"
                       x-data="{ on: @js((bool) old('is_published', $post->is_published)) }">
                    <span><span class="block text-sm font-bold text-ink">Show on website</span><span class="text-xs text-slate-500">Drafts are only visible here</span></span>
                    <input type="hidden" name="is_published" :value="on ? 1 : 0">
                    <button type="button" x-on:click="on = ! on" class="relative h-6 w-11 shrink-0 rounded-full transition" :class="on ? 'bg-brand-400' : 'bg-slate-300'" role="switch" :aria-checked="on">
                        <span class="absolute top-0.5 size-5 rounded-full bg-white shadow transition-all" :class="on ? 'left-[1.375rem]' : 'left-0.5'"></span>
                    </button>
                </label>
                <div>
                    <label for="published_at" class="adm-label">Date</label>
                    <input id="published_at" type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" class="adm-input">
                    <p class="adm-help">A future date keeps it hidden until that day.</p>
                </div>
            </div>

            <div class="adm-card space-y-4 p-6">
                <h2 class="font-semibold text-ink">Photo</h2>
                <label class="group relative flex aspect-[16/10] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-md border-2 border-dashed border-slate-300 bg-slate-50 text-center transition hover:border-brand-400">
                    <template x-if="preview && ! removed">
                        <img :src="preview" alt="" class="absolute inset-0 size-full object-cover">
                    </template>
                    <span class="relative flex flex-col items-center gap-2 rounded-md px-4 py-3" :class="preview && ! removed ? 'bg-white/90 shadow opacity-0 group-hover:opacity-100 transition' : ''">
                        <x-svg-icon name="photo" class="size-8 text-slate-400" />
                        <span class="text-sm font-bold text-ink">Click to upload a photo</span>
                        <span class="text-xs text-slate-500">JPG, PNG or WEBP, up to 8 MB</span>
                    </span>
                    <input type="file" name="image" accept="image/*" class="sr-only"
                           x-on:change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); removed = false }">
                </label>
                @error('image')<p class="adm-error">{{ $message }}</p>@enderror
                @if ($post->image)
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remove_image" value="1" x-model="removed" class="size-4 rounded border-slate-300"> Remove current photo
                    </label>
                @endif
            </div>

            <div class="flex gap-2">
                <button type="submit" class="adm-btn-primary flex-1">{{ $editing ? 'Save changes' : 'Publish' }}</button>
                <a href="{{ route('admin.posts.index') }}" class="adm-btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</x-layouts::app>
