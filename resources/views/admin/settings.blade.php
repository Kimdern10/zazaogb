@php
    $groups = [
        'Home page' => ['icon' => 'home', 'fields' => [
            'hero_eyebrow' => ['Small text above the headline', 'input'],
            'hero_line_1' => ['Headline line 1', 'input'],
            'hero_line_2' => ['Headline line 2 (shown in your theme colour)', 'input'],
            'hero_line_3' => ['Headline line 3', 'input'],
            'hero_text' => ['Intro text under the headline', 'textarea'],
        ]],
        'Key numbers' => ['icon' => 'chart', 'note' => 'The four figures under the big photo on the home page. Leave the first number empty to show your product count automatically.', 'fields' => [
            'stat_1_value' => ['Number 1', 'input'], 'stat_1_label' => ['Label 1', 'input'],
            'stat_2_value' => ['Number 2', 'input'], 'stat_2_label' => ['Label 2', 'input'],
            'stat_3_value' => ['Number 3', 'input'], 'stat_3_label' => ['Label 3', 'input'],
            'stat_4_value' => ['Number 4', 'input'], 'stat_4_label' => ['Label 4', 'input'],
        ]],
        'Trust section' => ['icon' => 'shield', 'note' => 'The "standards" strip on the home page. Only list what is true for your business. Leave the list empty to hide the section.', 'fields' => [
            'trust_title' => ['Heading', 'input'],
            'trust_items' => ['Items (one per line)', 'textarea-lg'],
        ]],
        'Foundation' => ['icon' => 'users', 'note' => 'The "Small Actions, Lasting Impact" section on the home page and the Foundation page. Leave the text empty to hide both. The photo is set in Photos & files.', 'fields' => [
            'foundation_title' => ['Heading', 'input'],
            'foundation_intro' => ['Short introduction', 'textarea'],
            'foundation_text' => ['Main text (blank line between paragraphs)', 'textarea-lg'],
        ]],
        'Company' => ['icon' => 'building', 'fields' => [
            'company_name' => ['Company name', 'input'],
            'tagline' => ['Tagline', 'input'],
            'about_intro' => ['Short introduction (footer & about page)', 'textarea'],
            'about_text' => ['About page text (blank line between paragraphs)', 'textarea-lg'],
            'enquiry_intro' => ['Text above the enquiry form', 'textarea'],
        ]],
        'Contact' => ['icon' => 'phone', 'fields' => [
            'email' => ['Email address', 'input'],
            'phone_ng' => ['Nigeria phone', 'input'],
            'phone_us' => ['USA phone', 'input'],
            'whatsapp_ng' => ['Nigeria WhatsApp (optional)', 'input'],
            'whatsapp_us' => ['USA WhatsApp (optional)', 'input'],
            'legal_line' => ['Company registration line for the footer (optional), e.g. "ZazaOGB Metals and Minerals Ltd, RC No: ..."', 'textarea'],
            'address_ng' => ['Nigeria address', 'textarea'],
            'address_us' => ['USA address', 'textarea'],
        ]],
        'Values' => ['icon' => 'star', 'note' => 'The cards on the Our Values page. Change the words, pick an icon, reorder with the arrows or remove a value.', 'list' => ['key' => 'values_items', 'add' => 'Add a value', 'columns' => [
            'title' => ['Value', 'input'], 'icon' => ['Icon', 'icon'], 'text' => ['Description', 'textarea'],
        ]]],
        'How it works' => ['icon' => 'chart', 'note' => 'The step slider on the home and About pages. Add, remove or reorder steps; the timeline and numbers update by themselves.', 'fields' => [
            'steps_kicker' => ['Small label', 'input'],
            'steps_title' => ['Heading', 'input'],
        ], 'list' => ['key' => 'steps_items', 'add' => 'Add a step', 'columns' => [
            'title' => ['Step name', 'input'], 'short' => ['Code (e.g. LOI)', 'short'], 'icon' => ['Icon', 'icon'], 'text' => ['Description', 'textarea'],
        ]]],
        'FAQ' => ['icon' => 'chat', 'note' => 'Questions and answers shown on the home and Contact pages. Remove them all to hide the section.', 'fields' => [
            'faq_title' => ['Heading', 'input'],
            'faq_intro' => ['Short text under the heading', 'input'],
        ], 'list' => ['key' => 'faq_items', 'add' => 'Add a question', 'columns' => [
            'q' => ['Question', 'input'], 'a' => ['Answer', 'textarea'],
        ]]],
        'Product groups' => ['icon' => 'cube', 'note' => 'The groups used to filter products (e.g. Precious Metals). Renaming a group keeps its products in it. If you remove a group, its products show as "Metals & Minerals" until you choose a new group for them.', 'list' => ['key' => 'product_groups', 'add' => 'Add a group', 'columns' => [
            'key' => ['', 'hidden'], 'label' => ['Group name', 'input'], 'icon' => ['Icon', 'icon'], 'text' => ['Short description (Products page)', 'textarea'],
        ]]],
        'Page banners' => ['icon' => 'photo', 'note' => 'The dark banner at the top of each page: small label, big heading and the line under it.', 'fields' => [
            'banner_about_eyebrow' => ['About: small label', 'input'], 'banner_about_heading' => ['About: heading', 'input'],
            'banner_values_eyebrow' => ['Our Values: small label', 'input'], 'banner_values_heading' => ['Our Values: heading', 'input'], 'banner_values_text' => ['Our Values: text', 'textarea'],
            'banner_products_eyebrow' => ['Products: small label', 'input'], 'banner_products_heading' => ['Products: heading', 'input'], 'banner_products_text' => ['Products: text', 'textarea'],
            'banner_gallery_eyebrow' => ['Gallery: small label', 'input'], 'banner_gallery_heading' => ['Gallery: heading', 'input'], 'banner_gallery_text' => ['Gallery: text', 'textarea'],
            'banner_news_eyebrow' => ['News: small label', 'input'], 'banner_news_heading' => ['News: heading', 'input'], 'banner_news_text' => ['News: text', 'textarea'],
            'banner_contact_eyebrow' => ['Contact: small label', 'input'], 'banner_contact_heading' => ['Contact: heading', 'input'], 'banner_contact_text' => ['Contact: text', 'textarea'],
        ]],
        'Legal pages' => ['icon' => 'document', 'note' => 'Your Privacy Policy and Terms of Use pages (linked in the website footer). The text below is a starting template: please have it checked by your lawyer and add your real company details.', 'fields' => [
            'legal_updated' => ['"Last updated" date shown on both pages', 'input'],
            'privacy_text' => ['Privacy Policy', 'editor'],
            'terms_text' => ['Terms of Use', 'editor'],
        ]],
        'Error page' => ['icon' => 'search', 'note' => 'What visitors see if they open a link that doesn\'t exist (a "404" page). It keeps your menu and suggests your products.', 'fields' => [
            'error_404_title' => ['Heading', 'input'],
            'error_404_text' => ['Text', 'textarea'],
        ]],
        'Social media' => ['icon' => 'globe', 'fields' => [
            'linkedin_url' => ['LinkedIn URL', 'input'],
            'facebook_url' => ['Facebook URL', 'input'],
            'instagram_url' => ['Instagram URL', 'input'],
            'x_url' => ['X (Twitter) URL', 'input'],
        ]],
    ];
@endphp
<x-layouts::app :title="__('Company & Theme')">
    @include('admin.partials.page-header', [
        'heading' => 'Company & Theme',
        'subheading' => 'Your website colour, photos, text, phone numbers and addresses.',
    ])

    @include('admin.partials.status')

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6" x-data="{ tab: @js($errors->keys() && collect($errors->keys())->contains(fn ($k) => (str_starts_with($k, 'photo_') || in_array($k, ['hero_video', 'company_profile']))) ? 'photos' : 'theme') }">
        @csrf
        @method('PUT')

        {{-- Tabs --}}
        <div class="adm-card flex gap-1 overflow-x-auto p-1.5">
            @foreach (['theme' => ['swatch', 'Theme colour'], 'photos' => ['photo', 'Photos & files']] + collect($groups)->mapWithKeys(fn ($g, $name) => [\Illuminate\Support\Str::slug($name) => [$g['icon'], $name]])->all() as $tabKey => [$tabIcon, $tabLabel])
                <button type="button" x-on:click="tab = '{{ $tabKey }}'"
                        class="flex shrink-0 items-center gap-2 rounded-md px-4 py-2.5 text-sm font-bold transition"
                        :class="tab === '{{ $tabKey }}' ? 'bg-brand-400 text-ink' : 'text-slate-500 hover:bg-paper hover:text-ink'">
                    <x-svg-icon :name="$tabIcon" class="size-4" /> {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        {{-- Theme --}}
        <div x-show="tab === 'theme'" class="adm-card p-6" x-data="{ theme: @js(old('theme', $values['theme'])) }">
            <h2 class="font-semibold text-ink">Theme colour</h2>
            <p class="mt-1 text-sm text-slate-500">The one colour used for buttons, links and highlights across your website and this admin panel. "Logo Gold" matches your logo.</p>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (\App\Support\Theme::all() as $themeKey => $themeOption)
                    <label class="cursor-pointer rounded-lg p-1.5 ring-2 transition" :class="theme === @js($themeKey) ? 'ring-brand-600' : 'ring-transparent hover:ring-slate-200'">
                        <input type="radio" name="theme" value="{{ $themeKey }}" x-model="theme" class="sr-only">
                        <span class="block overflow-hidden rounded-md ring-1 ring-slate-200">
                            <span class="flex h-24 items-end gap-2 p-3" style="background: {{ $themeOption['shades']['50'] }}">
                                <span class="rounded px-3 py-1.5 text-xs font-semibold text-[#0e0f12]" style="background: {{ $themeOption['shades']['400'] }}">Button</span>
                                <span class="mb-1.5 h-1 w-10" style="background: {{ $themeOption['shades']['500'] }}"></span>
                            </span>
                            <span class="flex items-center justify-between bg-white px-3 py-2.5">
                                <span class="text-sm font-bold text-ink">{{ $themeOption['label'] }}</span>
                                <span class="flex size-5 items-center justify-center rounded-full" :class="theme === @js($themeKey) ? 'bg-brand-400 text-ink' : 'ring-1 ring-slate-300'">
                                    <svg x-show="theme === @js($themeKey)" class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="3.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Photos --}}
        <div x-show="tab === 'photos'" x-cloak class="adm-card p-6">
            <h2 class="font-semibold text-ink">Website photos</h2>
            <p class="mt-1 text-sm text-slate-500">Free stock photos show until you upload your own. Use wide, landscape photos (at least 2000px wide for the big ones). JPG, PNG or WebP, up to 8 MB each. Product photos are added on each product's page.</p>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($photos as $photoKey => $photo)
                    <div class="overflow-hidden rounded-lg ring-1 ring-line" x-data="{ preview: @js($photo['url']), stock: @js(! $photo['own']), removed: false }">
                        <div class="relative aspect-[16/10] bg-paper">
                            <template x-if="preview && ! removed">
                                <img :src="preview" alt="" class="size-full object-cover">
                            </template>
                            <div x-show="! preview || removed" class="flex size-full items-center justify-center text-sm text-slate-400">The free stock photo will show</div>
                            <span x-show="stock && ! removed" class="absolute left-2 top-2 rounded bg-white/90 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Free stock photo</span>
                        </div>
                        <div class="space-y-3 p-4">
                            <p class="text-sm font-semibold text-ink">{{ $photo['label'] }}</p>
                            <label class="adm-btn-secondary adm-btn-sm cursor-pointer">
                                <x-svg-icon name="photo" class="size-4" /> <span>Upload your own photo</span>
                                <input type="file" name="photo_{{ $photoKey }}" accept="image/jpeg,image/png,image/webp" class="sr-only"
                                       x-on:change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); removed = false; stock = false }">
                            </label>
                            @if ($photo['own'])
                                <label class="flex items-center gap-2 text-xs text-slate-500">
                                    <input type="checkbox" name="remove_photos[]" value="{{ $photoKey }}" x-model="removed" class="rounded border-slate-300"> Remove my photo (go back to the stock photo)
                                </label>
                            @endif
                            @error('photo_'.$photoKey)<p class="adm-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Video and company profile --}}
        <div x-show="tab === 'photos'" x-cloak class="grid gap-6 lg:grid-cols-2">
            <div class="adm-card space-y-4 p-6" x-data="{
                    removed: false,
                    {{-- Grabs the first frame of the chosen video, so the home page can show it while the video loads (no photo-then-video jump). --}}
                    async grabFirstFrame(event) {
                        const out = this.$refs.poster;
                        out.value = '';
                        const file = event.target.files[0];
                        if (! file || ! window.DataTransfer) return;
                        const video = document.createElement('video');
                        video.muted = true; video.playsInline = true; video.preload = 'auto';
                        video.src = URL.createObjectURL(file);
                        try {
                            await new Promise((resolve, reject) => { video.onloadeddata = resolve; video.onerror = reject; setTimeout(reject, 10000) });
                            video.currentTime = 0;
                            await new Promise((resolve) => { video.onseeked = resolve; setTimeout(resolve, 1500) });
                            const width = Math.min(1600, video.videoWidth);
                            if (! width) return;
                            const canvas = document.createElement('canvas');
                            canvas.width = width;
                            canvas.height = Math.round(width * video.videoHeight / video.videoWidth);
                            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.82));
                            if (! blob) return;
                            const files = new DataTransfer();
                            files.items.add(new File([blob], 'hero-video-poster.jpg', { type: 'image/jpeg' }));
                            out.files = files.files;
                        } catch (error) {
                            // No first frame: the stock photo shows while the video loads instead.
                        } finally {
                            URL.revokeObjectURL(video.src);
                        }
                    },
                }">
                <h2 class="font-semibold text-ink">Top of the home page</h2>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach (['video' => ['Video', 'A silent looping video'], 'photos' => ['Photo slideshow', 'The three slideshow photos']] as $modeKey => [$modeLabel, $modeHelp])
                        <label class="flex cursor-pointer items-start gap-3 rounded-md p-3 ring-1 ring-line has-[:checked]:bg-brand-50 has-[:checked]:ring-brand-400">
                            <input type="radio" name="hero_mode" value="{{ $modeKey }}" @checked(old('hero_mode', $values['hero_mode'] ?: 'video') === $modeKey) class="mt-1">
                            <span><span class="block text-sm font-semibold text-ink">{{ $modeLabel }}</span><span class="text-xs text-slate-500">{{ $modeHelp }}</span></span>
                        </label>
                    @endforeach
                </div>
                <p class="text-sm text-slate-500">{{ $heroVideo ? 'Your own video is playing.' : 'A free stock video of a mining quarry plays until you upload your own.' }} MP4 or WebM, up to 50 MB. 10 to 30 seconds works best.</p>
                @if ($heroVideo)
                    <video src="{{ $heroVideo }}" class="aspect-video w-full rounded-md bg-ink object-cover" muted loop playsinline controls x-show="! removed"></video>
                    <label class="flex items-center gap-2 text-xs text-slate-500">
                        <input type="checkbox" name="remove_hero_video" value="1" x-model="removed" class="rounded border-slate-300"> Remove my video (go back to the stock video)
                    </label>
                @endif
                <input type="file" name="hero_poster" x-ref="poster" accept="image/jpeg" class="hidden" tabindex="-1" aria-hidden="true">
                <input type="file" name="hero_video" accept="video/mp4,video/x-m4v,video/quicktime,video/webm" x-on:change="grabFirstFrame($event)" class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-400 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-ink">
                @error('hero_video')<p class="adm-error">{{ $message }}</p>@enderror
            </div>
            <div class="adm-card space-y-4 p-6" x-data="{ removed: false }">
                <h2 class="font-semibold text-ink">Company profile (PDF)</h2>
                <p class="text-sm text-slate-500">Visitors can download it from the home page, the About page and the footer. Up to 20 MB.</p>
                @if ($profile)
                    <a href="{{ $profile }}" target="_blank" class="adm-btn-secondary adm-btn-sm" x-show="! removed"><x-svg-icon name="document" class="size-4" /> View current PDF</a>
                    <label class="flex items-center gap-2 text-xs text-slate-500">
                        <input type="checkbox" name="remove_company_profile" value="1" x-model="removed" class="rounded border-slate-300"> Remove the PDF
                    </label>
                @else
                    <p class="text-sm font-medium text-slate-400">No PDF uploaded yet, so the download buttons are hidden.</p>
                @endif
                <input type="file" name="company_profile" accept="application/pdf" class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-400 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-ink">
                @error('company_profile')<p class="adm-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Text groups --}}
        @foreach ($groups as $group => $config)
            <div x-show="tab === '{{ \Illuminate\Support\Str::slug($group) }}'" x-cloak class="adm-card p-6">
                <h2 class="font-semibold text-ink">{{ $group }}</h2>
                @isset($config['note'])<p class="mt-1 text-sm text-slate-500">{{ $config['note'] }}</p>@endisset
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    @foreach ($config['fields'] ?? [] as $key => [$label, $type])
                        <div class="{{ str_starts_with($type, 'textarea') || $type === 'editor' ? 'sm:col-span-2' : '' }}">
                            <label for="setting-{{ $key }}" class="adm-label">{{ $label }}</label>
                            @if ($type === 'editor')
                                <textarea id="setting-{{ $key }}" name="{{ $key }}" rows="14" class="adm-input" data-editor data-editor-height="420">{{ old($key, $values[$key]) }}</textarea>
                            @elseif (str_starts_with($type, 'textarea'))
                                <textarea id="setting-{{ $key }}" name="{{ $key }}" rows="{{ $type === 'textarea-lg' ? 10 : 3 }}" class="adm-input">{{ old($key, $values[$key]) }}</textarea>
                            @else
                                <input id="setting-{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="adm-input">
                            @endif
                            @error($key)<p class="adm-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
                @isset($config['list'])
                    <div class="mt-6">
                        @include('admin.settings.list-editor', [
                            'key' => $config['list']['key'],
                            'rows' => \App\Models\Setting::list($config['list']['key']),
                            'columns' => $config['list']['columns'],
                            'addLabel' => $config['list']['add'],
                        ])
                    </div>
                @endisset
            </div>
        @endforeach

        <div class="sticky bottom-4 z-10 flex items-center justify-between gap-4 rounded-lg border border-line bg-white px-5 py-4 shadow-[0_8px_24px_-12px_rgb(0_0_0/0.15)]">
            <p class="text-sm text-slate-500">All tabs are saved together.</p>
            <button type="submit" class="adm-btn-primary px-6">Save changes</button>
        </div>
    </form>
</x-layouts::app>
