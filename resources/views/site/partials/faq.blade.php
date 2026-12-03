@php
    // Edited in Admin → Company & Theme → FAQ.
    $faqs = collect(\App\Models\Setting::list('faq_items'))->filter(fn ($f) => filled($f['q'] ?? null))->map(fn ($f) => [$f['q'], $f['a'] ?? ''])->values()->all();
@endphp
@if (count($faqs))
<section class="border-t border-line bg-white py-24 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4" data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
            <p class="kicker">FAQ</p>
            <h2 class="section-title mt-6">{{ \App\Models\Setting::get('faq_title') }}</h2>
            @if ($faqIntro = \App\Models\Setting::get('faq_intro'))<p class="mt-5 text-lg text-slate-600">{{ $faqIntro }}</p>@endif
            <a href="{{ route('contact') }}#enquiry" class="link-more mt-8">Ask a question <x-svg-icon name="arrow-right" class="size-4" /></a>
        </div>
        <div class="border-t border-line lg:col-span-7 lg:col-start-6" x-data="{ open: 0 }">
            @foreach ($faqs as $i => [$question, $answer])
                <div class="border-b border-line">
                    <button type="button" class="flex w-full items-center justify-between gap-6 py-6 text-left"
                            x-on:click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}">
                        <span class="text-lg font-semibold text-ink">{{ $question }}</span>
                        <span class="flex size-8 shrink-0 items-center justify-center text-ink transition duration-200" :class="open === {{ $i }} && 'rotate-45 rounded-full bg-brand-400'">
                            <x-svg-icon name="plus" class="size-5" stroke="2" />
                        </span>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                        <p class="max-w-2xl pb-6 leading-relaxed text-slate-600">{{ $answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
