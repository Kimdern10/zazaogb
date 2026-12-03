<x-layouts::app :title="__('Create a plugin')">
    @include('admin.partials.page-header', [
        'heading' => 'Create a plugin',
        'subheading' => 'Add any tool that gives you a code snippet. It appears on every page of the public website.',
        'back' => route('admin.plugins.index'),
    ])

    <form method="POST" action="{{ route('admin.plugins.store') }}" class="grid max-w-5xl gap-6 lg:grid-cols-3">
        @csrf

        <div class="adm-card space-y-5 p-6 lg:col-span-2">
            <div>
                <label for="name" class="adm-label">Plugin name <span class="text-red-500">*</span></label>
                <input id="name" name="name" value="{{ old('name') }}" required maxlength="80" placeholder="e.g. Facebook Pixel" class="adm-input">
                @error('name')<p class="adm-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description" class="adm-label">Short description</label>
                <input id="description" name="description" value="{{ old('description') }}" maxlength="200" placeholder="What does it do? Only you see this." class="adm-input">
            </div>
            <div>
                <label for="location" class="adm-label">Where on the page <span class="text-red-500">*</span></label>
                <select id="location" name="location" class="adm-input">
                    @foreach (\App\Support\PluginRegistry::LOCATIONS as $locationKey => $locationLabel)
                        <option value="{{ $locationKey }}" @selected(old('location', 'bottom') === $locationKey)>{{ $locationLabel }}</option>
                    @endforeach
                </select>
                <p class="adm-help">Check the tool's instructions. Most say "paste in the &lt;head&gt;" or "paste before &lt;/body&gt;" (that means Bottom).</p>
            </div>
            <div>
                <label for="code" class="adm-label">Code <span class="text-red-500">*</span></label>
                <textarea id="code" name="code" rows="14" required class="adm-input font-mono text-xs" placeholder="<script>...</script>">{{ old('code') }}</textarea>
                @error('code')<p class="adm-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="space-y-6">
            <div class="adm-card space-y-4 p-6">
                <h2 class="font-semibold text-ink">How it works</h2>
                <ol class="list-decimal space-y-2 pl-5 text-sm text-slate-600">
                    <li>Copy the code snippet the tool gives you.</li>
                    <li>Paste it here and pick where it goes.</li>
                    <li>Save. You can switch it off, edit or delete it any time in Plugins.</li>
                </ol>
                <p class="rounded-md bg-brand-50 p-3 text-xs text-ink">Only paste code from services you trust. It runs on every page of your website.</p>
            </div>
            <label class="adm-card flex cursor-pointer items-center justify-between gap-4 p-5" x-data="{ on: true }">
                <span class="text-sm font-semibold text-ink">Switch on now</span>
                <input type="hidden" name="is_enabled" :value="on ? 1 : 0">
                <button type="button" x-on:click="on = ! on" class="relative h-7 w-12 shrink-0 rounded-full transition" :class="on ? 'bg-brand-400' : 'bg-slate-300'" role="switch" :aria-checked="on">
                    <span class="absolute top-1 size-5 rounded-full bg-white shadow transition-all" :class="on ? 'left-6' : 'left-1'"></span>
                </button>
            </label>
            <div class="flex gap-2">
                <button type="submit" class="adm-btn-primary flex-1">Create plugin</button>
                <a href="{{ route('admin.plugins.index') }}" class="adm-btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</x-layouts::app>
