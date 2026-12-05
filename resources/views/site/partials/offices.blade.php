@php
    $tel = fn (?string $phone) => 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    $offices = [
        ['photo' => 'office-ng', 'title' => 'Nigeria office', 'city' => 'Lekki, Lagos', 'address' => \App\Models\Setting::get('address_ng'), 'phone' => \App\Models\Setting::get('phone_ng'), 'whatsapp' => \App\Models\Setting::get('whatsapp_ng')],
        ['photo' => 'office-us', 'title' => 'USA office', 'city' => 'Tobyhanna, Pennsylvania', 'address' => \App\Models\Setting::get('address_us'), 'phone' => \App\Models\Setting::get('phone_us'), 'whatsapp' => \App\Models\Setting::get('whatsapp_us')],
    ];
    $officeEmail = \App\Models\Setting::get('email');
@endphp
<div class="grid gap-12 md:grid-cols-2 md:gap-8">
    @foreach ($offices as $i => $office)
        <div data-reveal style="--delay: {{ $i * 100 }}ms" x-data x-intersect.once="$el.classList.add('is-visible')">
            <x-site-photo :name="$office['photo']" :label="$office['city']" sizes="(min-width: 768px) 50vw, 100vw" class="aspect-[16/8] w-full" />
            <p class="mt-6 inline-block bg-brand-400 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-ink">{{ $office['title'] }}</p>
            <h3 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $office['city'] }}</h3>
            <p class="mt-3 leading-relaxed text-slate-600">{{ $office['address'] }}</p>
            <div class="mt-3 flex flex-wrap gap-x-6 gap-y-1 text-[15px] font-semibold">
                @if ($office['phone'])<a href="{{ $tel($office['phone']) }}" class="text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $office['phone'] }}</a>@endif
                @if ($office['whatsapp'])<a href="https://wa.me/{{ preg_replace('/\D/', '', $office['whatsapp']) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4"><x-social-icon name="WhatsApp" class="size-4 text-[#1DA851]" /> WhatsApp {{ $office['whatsapp'] }}</a>@endif
                @if ($officeEmail)<a href="mailto:{{ $officeEmail }}" class="text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $officeEmail }}</a>@endif
            </div>
        </div>
    @endforeach
</div>
