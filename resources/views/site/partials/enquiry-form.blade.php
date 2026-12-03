{{-- Enquiry section. Pass $selected to pre-select a product. --}}
@php
    $waPlugin = \App\Models\Plugin::active('whatsapp-chat');
    $waNumber = $waPlugin ? preg_replace('/\D/', '', $waPlugin['phone'] ?? '') : '';
    $enqPhone = \App\Models\Setting::get('phone_ng');
    $enqEmail = \App\Models\Setting::get('email');
@endphp
<section id="enquiry" class="scroll-mt-24 bg-paper py-24 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4" data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
            <p class="kicker">Enquiry</p>
            <h2 class="section-title mt-6">Tell us what you need</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">{{ \App\Models\Setting::get('enquiry_intro') }}</p>

            <div class="mt-10 border-t border-line">
                @if ($waNumber)
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="group flex items-center gap-4 border-b border-line py-5">
                        <span class="flex size-11 shrink-0 items-center justify-center bg-[#25D366]"><svg class="size-5 text-white" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16.04 3C8.86 3 3.03 8.82 3.03 16c0 2.29.6 4.53 1.74 6.5L3 29l6.68-1.75A12.94 12.94 0 0 0 16.04 29C23.2 29 29 23.18 29 16S23.2 3 16.04 3Zm5.86 15.7c-.32-.16-1.9-.94-2.2-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.22-.37.24-.69.08-.32-.16-1.36-.5-2.59-1.6-.96-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.5.14-.65.14-.15.32-.38.48-.56.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.1-1.12 2.67 0 1.57 1.15 3.1 1.31 3.3.16.22 2.26 3.45 5.47 4.84 3.21 1.39 3.21.93 3.79.87.58-.05 1.9-.78 2.17-1.53.27-.75.27-1.4.19-1.53-.08-.13-.29-.21-.61-.37Z"/></svg></span>
                        <span class="flex-1"><span class="block font-semibold text-ink">Chat on WhatsApp</span><span class="text-sm text-slate-500">Fastest way to reach us</span></span>
                        <x-svg-icon name="arrow-up-right" class="size-5 text-slate-400 transition group-hover:text-ink" />
                    </a>
                @endif
                @if ($enqPhone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $enqPhone) }}" class="group flex items-center gap-4 border-b border-line py-5">
                        <span class="flex size-11 shrink-0 items-center justify-center bg-brand-400"><x-svg-icon name="phone" class="size-5 text-ink" /></span>
                        <span class="flex-1"><span class="block font-semibold text-ink">{{ $enqPhone }}</span><span class="text-sm text-slate-500">Call our Lagos office</span></span>
                        <x-svg-icon name="arrow-up-right" class="size-5 text-slate-400 transition group-hover:text-ink" />
                    </a>
                @endif
                @if ($enqEmail)
                    <a href="mailto:{{ $enqEmail }}" class="group flex items-center gap-4 border-b border-line py-5">
                        <span class="flex size-11 shrink-0 items-center justify-center bg-brand-400"><x-svg-icon name="mail" class="size-5 text-ink" /></span>
                        <span class="flex-1"><span class="block font-semibold text-ink">{{ $enqEmail }}</span><span class="text-sm text-slate-500">Send us an email</span></span>
                        <x-svg-icon name="arrow-up-right" class="size-5 text-slate-400 transition group-hover:text-ink" />
                    </a>
                @endif
            </div>
        </div>

        <div class="lg:col-span-7 lg:col-start-6" data-reveal style="--delay: 120ms" x-data x-intersect.once="$el.classList.add('is-visible')">
            <livewire:pages::site.enquiry-form :selected="$selected ?? null" />
        </div>
    </div>
</section>
