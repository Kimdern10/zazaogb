{{-- Editable list (Values, How it works, FAQ, Product groups, plugin lists such as Certifications).
     Needs: $key (field name), $rows (array), $columns (field => [label, type]), $addLabel. Optional: $uploadUrl for "upload" columns.
     Column types: input, short, textarea, icon, upload, date, select (choices as a third item), hidden. Saved as JSON in a hidden field. --}}
@php
    $iconChoices = ['shield', 'eye', 'document', 'users', 'globe', 'star', 'chart', 'pencil', 'banknote', 'truck', 'bolt', 'sparkles', 'scale', 'check-circle', 'lock', 'building', 'cube', 'map-pin', 'phone', 'mail', 'clock', 'cog', 'wrench', 'megaphone', 'home', 'photo', 'chat'];
    $blank = collect($columns)->map(fn (array $column) => ($column[1] ?? '') === 'select' ? (string) array_key_first($column[2] ?? []) : '')->all();
@endphp
<div x-data="{
        rows: @js(array_values($rows)),
        blank: @js($blank),
        add() { this.rows.push({ ...this.blank }); this.$nextTick(() => this.$el.querySelector('[data-row]:last-of-type input, [data-row]:last-of-type textarea')?.focus()) },
        remove(i) { this.rows.splice(i, 1) },
        uploading: null,
        uploadError: '',
        async upload(event, i, field) {
            const file = event.target.files[0];
            if (! file) return;
            this.uploading = i + field; this.uploadError = '';
            const body = new FormData();
            body.append('file', file);
            body.append('_token', document.querySelector('input[name=_token]')?.value || '');
            try {
                const response = await fetch(@js($uploadUrl ?? ''), { method: 'POST', body, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                const json = await response.json().catch(() => ({}));
                if (! response.ok) throw new Error(json.errors?.file?.[0] || json.message || 'The upload did not work. Please try again.');
                this.rows[i][field] = json.url;
            } catch (error) { this.uploadError = error.message } finally { this.uploading = null; event.target.value = '' }
        },
        move(i, d) { const j = i + d; if (j < 0 || j >= this.rows.length) return; const r = this.rows.splice(i, 1)[0]; this.rows.splice(j, 0, r) },
     }">
    <input type="hidden" name="{{ $key }}" value="{{ json_encode(array_values($rows), JSON_UNESCAPED_UNICODE) }}" :value="JSON.stringify(rows)">

    <div class="space-y-3">
        <template x-for="(row, i) in rows" :key="i">
            <div data-row class="rounded-lg bg-slate-50/70 p-4 ring-1 ring-slate-200">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400" x-text="'#' + String(i + 1).padStart(2, '0')"></span>
                    <div class="flex items-center gap-1">
                        <button type="button" x-on:click="move(i, -1)" :disabled="i === 0" class="flex size-8 items-center justify-center rounded-md text-slate-500 ring-1 ring-slate-200 hover:bg-white disabled:opacity-30" title="Move up"><x-svg-icon name="arrow-up" class="size-4" /></button>
                        <button type="button" x-on:click="move(i, 1)" :disabled="i === rows.length - 1" class="flex size-8 rotate-180 items-center justify-center rounded-md text-slate-500 ring-1 ring-slate-200 hover:bg-white disabled:opacity-30" title="Move down"><x-svg-icon name="arrow-up" class="size-4" /></button>
                        <button type="button" x-on:click="remove(i)" class="flex size-8 items-center justify-center rounded-md text-red-600 ring-1 ring-red-200 hover:bg-red-50" title="Remove"><x-svg-icon name="trash" class="size-4" /></button>
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-6">
                    @foreach ($columns as $field => $column)
                        @php [$label, $type] = $column; @endphp
                        @continue($type === 'hidden')
                        <label @class(['block', 'sm:col-span-6' => $type === 'textarea' || $type === 'upload', 'sm:col-span-2' => in_array($type, ['icon', 'short', 'select'], true), 'sm:col-span-3' => $type === 'date', 'sm:col-span-4' => $type === 'input'])>
                            <span class="mb-1 block text-xs font-semibold text-slate-600">{{ $label }}</span>
                            @if ($type === 'textarea')
                                <textarea x-model="row.{{ $field }}" rows="2" class="adm-input"></textarea>
                            @elseif ($type === 'icon')
                                <span class="flex items-center gap-2">
                                    <select x-model="row.{{ $field }}" class="adm-input">
                                        <option value="">Automatic</option>
                                        @foreach ($iconChoices as $iconChoice)
                                            <option value="{{ $iconChoice }}">{{ ucfirst(str_replace('-', ' ', $iconChoice)) }}</option>
                                        @endforeach
                                    </select>
                                </span>
                            @elseif ($type === 'select')
                                <select x-model="row.{{ $field }}" class="adm-input">
                                    @foreach ($column[2] ?? [] as $choiceValue => $choiceLabel)
                                        <option value="{{ $choiceValue }}">{{ $choiceLabel }}</option>
                                    @endforeach
                                </select>
                            @elseif ($type === 'date')
                                <input type="date" x-model="row.{{ $field }}" class="adm-input">
                            @elseif ($type === 'upload')
                                <span class="flex items-center gap-2">
                                    <input x-model="row.{{ $field }}" placeholder="Upload a file, or paste a link" class="adm-input">
                                    <a x-show="row.{{ $field }}" x-cloak :href="row.{{ $field }}" target="_blank" rel="noopener" class="adm-btn-secondary shrink-0" title="Open the file"><x-svg-icon name="eye" class="size-4" /></a>
                                    <span class="adm-btn-secondary relative shrink-0 cursor-pointer">
                                        <x-svg-icon name="arrow-up" class="size-4" />
                                        <span x-text="uploading === i + '{{ $field }}' ? 'Uploading...' : 'Upload'"></span>
                                        <input type="file" accept=".pdf,image/*" class="absolute inset-0 cursor-pointer opacity-0" x-on:change="upload($event, i, '{{ $field }}')">
                                    </span>
                                </span>
                                <span class="mt-1 block text-xs text-slate-500">PDF, JPG, PNG, WebP or GIF, up to 10 MB.</span>
                            @else
                                <input x-model="row.{{ $field }}" class="adm-input">
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>
        </template>
    </div>

    <p x-show="uploadError" x-cloak x-text="uploadError" class="adm-error mt-3"></p>

    <p x-show="! rows.length" x-cloak class="rounded-lg border-2 border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Nothing here yet. This section is hidden on the website until you add something.</p>

    <button type="button" x-on:click="add()" class="adm-btn-secondary mt-4"><x-svg-icon name="plus" class="size-4" /> {{ $addLabel }}</button>
</div>
