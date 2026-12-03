@php
    // Edited in Admin → Company & Theme → How it works.
    $steps = array_values(array_filter(\App\Models\Setting::list('steps_items'), fn ($s) => filled($s['title'] ?? null)));
    $stepIcons = ['document', 'shield', 'chart', 'pencil', 'banknote', 'truck'];
    foreach ($steps as $n => $stepRow) {
        $steps[$n]['icon'] = ($stepRow['icon'] ?? '') ?: $stepIcons[$n % count($stepIcons)];
        $steps[$n]['short'] = $stepRow['short'] ?? '';
        $steps[$n]['text'] = $stepRow['text'] ?? '';
    }
@endphp
@if (count($steps))
{{-- "How it works": a swipeable step slider with arrows, progress line and autoplay. --}}
<section class="overflow-hidden bg-paper py-24 sm:py-28" data-steps
         x-data="{
            active: 0, total: {{ count($steps) }}, timer: null, paused: false, pinned: false, goOverride: null,
            track() { return this.$refs.track },
            go(i) {
                if (this.goOverride) return this.goOverride((i + this.total) % this.total);
                this.active = (i + this.total) % this.total;
                const card = this.track().children[this.active];
                this.track().scrollTo({ left: card.offsetLeft - this.track().offsetLeft, behavior: 'smooth' });
            },
            next() { this.go(this.active + 1) },
            prev() { this.go(this.active - 1) },
            sync() {
                const t = this.track(), cards = [...t.children];
                if (t.scrollLeft + t.clientWidth >= t.scrollWidth - 8) { this.active = Math.max(this.active, this.total - 1); return }
                let best = 0, dist = Infinity;
                cards.forEach((c, i) => { const d = Math.abs(c.offsetLeft - t.offsetLeft - t.scrollLeft); if (d < dist) { dist = d; best = i } });
                this.active = best;
            },
            play() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                clearInterval(this.timer);
                this.timer = setInterval(() => { if (! this.paused && ! this.pinned && ! document.hidden) this.next() }, 5000);
            }
         }"
         x-init="play()"
         x-intersect:enter="paused = false" x-intersect:leave="paused = true"
         x-on:mouseenter="paused = true" x-on:mouseleave="paused = false"
         x-on:focusin="paused = true" x-on:focusout="paused = false"
         x-on:keydown.arrow-right="next()" x-on:keydown.arrow-left="prev()">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <div class="flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between">
            <div data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
                <p class="kicker">{{ \App\Models\Setting::get('steps_kicker') }}</p>
                <h2 class="section-title mt-5 max-w-2xl">{{ \App\Models\Setting::get('steps_title') }}</h2>
            </div>
            <div class="flex items-center gap-4">
                <p class="font-semibold tabular-nums text-ink"><span class="text-3xl" x-text="String(active + 1).padStart(2, '0')">01</span><span class="text-slate-400"> / {{ str_pad(count($steps), 2, '0', STR_PAD_LEFT) }}</span></p>
                <div class="flex gap-2">
                    <button type="button" x-on:click="prev()" class="step-arrow" aria-label="Previous step"><x-svg-icon name="arrow-left" class="size-5" /></button>
                    <button type="button" x-on:click="next()" class="step-arrow step-arrow--solid" aria-label="Next step"><x-svg-icon name="arrow-right" class="size-5" /></button>
                </div>
            </div>
        </div>

        {{-- Timeline: numbered dots joined by a line that fills as the steps move on --}}
        <div class="relative mt-14 hidden md:block" aria-hidden="true">
            <div class="absolute inset-x-0 top-1/2 h-[3px] -translate-y-1/2 bg-line"></div>
            <div class="absolute left-0 top-1/2 h-[3px] -translate-y-1/2 bg-brand-400 transition-all duration-700 ease-out" :style="'width:' + (total > 1 ? active / (total - 1) * 100 : 100) + '%'"></div>
            <ol class="relative flex justify-between">
                @foreach ($steps as $i => $step)
                    <li>
                        <button type="button" x-on:click="go({{ $i }})" tabindex="-1"
                                class="step-dot" :class="active >= {{ $i }} && 'is-done'" :aria-current="active === {{ $i }}">
                            <span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Slides --}}
    <div class="mx-auto mt-10 max-w-7xl px-5 lg:px-8">
        <ol x-ref="track" x-on:scroll.debounce.60ms="sync()"
            class="step-track -mx-5 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-px-5 px-5 pb-4 lg:mx-0 lg:scroll-px-0 lg:px-0"
            aria-label="Steps from enquiry to delivery">
            @foreach ($steps as $i => $step)
                <li class="step-card group snap-start" :class="active === {{ $i }} && 'is-active'"
                    x-on:click="go({{ $i }})" aria-roledescription="slide" aria-label="Step {{ $i + 1 }} of {{ count($steps) }}">
                    <span class="step-card__num" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="flex items-center justify-between gap-4">
                        <span class="step-card__icon"><x-svg-icon :name="$step['icon']" class="size-6" /></span>
                        @if ($step['short'])<span class="rounded-full bg-ink px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-400">{{ $step['short'] }}</span>@endif
                    </div>
                    <p class="mt-8 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Step {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                    <h3 class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-[15px] leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                    <span class="step-card__bar" aria-hidden="true"><span :class="active === {{ $i }} && ! paused && ! pinned && 'is-running'"></span></span>
                </li>
            @endforeach
        </ol>

        {{-- Dots for phones --}}
        <div class="mt-6 flex justify-center gap-2 md:hidden">
            @foreach ($steps as $i => $step)
                <button type="button" x-on:click="go({{ $i }})" class="h-1.5 rounded-full transition-all duration-500" :class="active === {{ $i }} ? 'w-8 bg-brand-500' : 'w-3 bg-slate-300'" aria-label="Step {{ $i + 1 }}"></button>
            @endforeach
        </div>
    </div>
</section>
@endif
