<x-layouts::app :title="$definition['name']">
    @include('admin.partials.page-header', [
        'heading' => $definition['name'],
        'subheading' => $definition['description'],
        'back' => route('admin.plugins.index'),
    ])

    @include('admin.partials.status')

    @if ($key === 'enquiry-notifications')
        <div class="adm-card mb-6 max-w-3xl space-y-3 p-6 text-sm text-slate-600">
            <h2 class="font-semibold text-ink">Before you switch this on: set up email sending</h2>
            <p>Your website sends email through your email provider. Open the <code class="rounded bg-paper px-1.5 py-0.5 text-ink">.env</code> file in your project folder and fill in the <code class="rounded bg-paper px-1.5 py-0.5 text-ink">MAIL_</code> lines from your provider. For example, Gmail:</p>
            <pre class="overflow-x-auto rounded-md bg-ink p-4 text-xs leading-relaxed text-white">MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourname@gmail.com
MAIL_PASSWORD="your 16-letter app password"
MAIL_FROM_ADDRESS=yourname@gmail.com
MAIL_FROM_NAME="ZazaOGB Metals and Minerals"</pre>
            <p>For Gmail, create the app password at <strong>myaccount.google.com → Security → App passwords</strong> (2-step verification must be on). Zoho Mail uses <strong>smtp.zoho.com</strong>, port 587. Then save below and press <strong>Send a test</strong>.</p>
        </div>
    @elseif ($key === 'metal-prices')
        @php $mpStatus = \App\Support\MetalPrices::status($values); @endphp
        <div class="adm-card mb-6 max-w-3xl space-y-2 p-6 text-sm text-slate-600">
            <p><strong class="text-ink">Getting a free Metals.dev key (2 minutes):</strong> go to <a href="https://metals.dev" target="_blank" rel="noopener" class="font-semibold text-ink underline">metals.dev</a> → Sign up (no card needed) → copy the API key from your dashboard → paste it below → Save.</p>
            <p>Prices are indicative and shown in US dollars: base metals per tonne (LME), gold, silver and platinum per troy ounce.</p>
            @if ($mpStatus)
                <p @class(['font-semibold', 'text-red-600' => str_starts_with($mpStatus, 'Last attempt failed'), 'text-amber-700' => str_starts_with($mpStatus, 'Test mode'), 'text-emerald-700' => ! str_starts_with($mpStatus, 'Last attempt failed') && ! str_starts_with($mpStatus, 'Test mode')])>{{ $mpStatus }}</p>
            @endif
        </div>
    @elseif ($key === 'activity-log')
        <div class="adm-card mb-6 flex max-w-3xl flex-wrap items-center justify-between gap-4 p-6 text-sm text-slate-600">
            <p>See every change your team made, newest first.</p>
            <a href="{{ route('admin.activity.index') }}" class="adm-btn-primary"><x-svg-icon name="clock" class="size-4" /> Open the activity log</a>
        </div>
    @elseif ($key === 'image-optimizer' && ! function_exists('imagewebp'))
        <div class="adm-card mb-6 max-w-3xl p-6 text-sm text-amber-800 ring-amber-200">
            Your server's PHP doesn't have image tools (GD) switched on, so photos are uploaded without compression. In Herd: open Herd → PHP → Extensions and make sure <strong>gd</strong> is enabled.
        </div>
    @elseif ($key === 'whatsapp-alerts')
        <div class="adm-card mb-6 max-w-3xl space-y-3 p-6 text-sm text-slate-600">
            <h2 class="font-semibold text-ink">How to get your free CallMeBot API key (about 2 minutes)</h2>
            <ol class="list-decimal space-y-1.5 pl-5">
                <li>Go to <a href="https://www.callmebot.com/blog/free-api-whatsapp-messages/" target="_blank" rel="noopener" class="font-semibold text-ink underline decoration-brand-400 decoration-2 underline-offset-4">callmebot.com → Free WhatsApp API</a>.</li>
                <li>Save the CallMeBot phone number shown there in your phone contacts.</li>
                <li>Send it the WhatsApp message shown on that page from the phone that should receive alerts.</li>
                <li>CallMeBot replies with your API key. Paste it below with your number, save, then press <strong>Send a test</strong>.</li>
            </ol>
            <p class="text-xs text-slate-500">CallMeBot is a free third-party service for alerts to your own number. It can't message your customers.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.plugins.update', $key) }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <label class="adm-card flex cursor-pointer items-center justify-between gap-4 p-6" x-data="{ on: @js((bool) old('is_enabled', $plugin->is_enabled)) }">
            <span>
                <span class="block font-semibold text-ink">Plugin is switched on</span>
                <span class="text-sm text-slate-500">When off, this feature is hidden from the website.</span>
            </span>
            <input type="hidden" name="is_enabled" :value="on ? 1 : 0">
            <button type="button" x-on:click="on = ! on" class="relative h-7 w-12 shrink-0 rounded-full transition" :class="on ? 'bg-brand-400' : 'bg-slate-300'" role="switch" :aria-checked="on">
                <span class="absolute top-1 size-5 rounded-full bg-white shadow transition-all" :class="on ? 'left-6' : 'left-1'"></span>
            </button>
        </label>

        <div class="adm-card space-y-5 p-6">
            <h2 class="font-semibold text-ink">Settings</h2>
            @foreach ($definition['fields'] as $field => $options)
                @php $current = old($field, $values[$field] ?? ''); @endphp
                @if ($key === 'seo-meta' && $field === 'title_home')
                    <div class="border-t border-line pt-5">
                        <h3 class="font-semibold text-ink">Each page on Google</h3>
                        <p class="mt-1 text-sm text-slate-500">Optional. Leave a box empty to use the page's normal title and the site description above. Keep titles under 60 characters and descriptions under 160.</p>
                    </div>
                @endif
                <div>
                    <label for="field-{{ $field }}" class="adm-label">{{ $options['label'] }}</label>
                    @if ($options['type'] === 'textarea')
                        <textarea id="field-{{ $field }}" name="{{ $field }}" rows="{{ str_contains($field, 'code') ? 12 : 5 }}" class="adm-input {{ str_contains($field, 'code') ? 'font-mono text-xs' : '' }}">{{ $current }}</textarea>
                    @elseif ($options['type'] === 'list')
                        @include('admin.settings.list-editor', [
                            'key' => $field,
                            'rows' => \App\Support\PluginRegistry::rows([$field => $current], $field),
                            'columns' => $options['columns'],
                            'addLabel' => $options['add'] ?? 'Add',
                            'uploadUrl' => route('admin.plugins.upload', $key),
                        ])
                    @elseif ($options['type'] === 'select')
                        <select id="field-{{ $field }}" name="{{ $field }}" class="adm-input">
                            @foreach ($options['options'] as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected($current === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @else
                        <input id="field-{{ $field }}" name="{{ $field }}" value="{{ $current }}" class="adm-input">
                    @endif
                    @if ($key === 'google-translate' && $field === 'languages')
                        <p class="adm-help">Examples: en (English), fr (French), ar (Arabic), zh-CN (Chinese), es (Spanish), pt (Portuguese), de (German), ha (Hausa), yo (Yoruba), ig (Igbo).</p>
                    @endif
                    @error($field)<p class="adm-error">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="adm-btn-primary">Save settings</button>
            <a href="{{ route('admin.plugins.index') }}" class="adm-btn-secondary">Cancel</a>
            @if (! empty($definition['test']))
                <button type="submit" form="plugin-test" class="adm-btn-secondary ml-auto"><x-svg-icon name="bolt" class="size-4" /> Send a test</button>
            @endif
        </div>
    </form>

    @if (! empty($definition['test']))
        <form id="plugin-test" method="POST" action="{{ route('admin.plugins.test', $key) }}" class="hidden">@csrf</form>
        <p class="mt-3 max-w-3xl text-xs text-slate-500">"Send a test" uses the settings you last saved, so save first.</p>
    @endif

    @if (! empty($definition['custom']))
        <form method="POST" action="{{ route('admin.plugins.destroy', $key) }}" class="mt-6 max-w-3xl" data-confirm="Its code will be removed from your website. This cannot be undone." data-confirm-title="Delete this plugin?">
            @csrf
            @method('DELETE')
            <button type="submit" class="adm-btn-danger"><x-svg-icon name="trash" class="size-4" /> Delete this plugin</button>
        </form>
    @endif
</x-layouts::app>
