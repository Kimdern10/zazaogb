{{-- Newsletter sign-up above the footer. Saved on this website (Admin → Subscribers) or sent to Mailchimp. --}}
@php
    $nlProvider = $config['provider'] ?? 'site';
    $nlMailchimp = $nlProvider === 'mailchimp' && str_starts_with((string) ($config['action_url'] ?? ''), 'https://');
@endphp
@if ($nlProvider === 'site' || $nlMailchimp)
    <section id="newsletter" class="relative overflow-hidden border-t border-line bg-ink text-white">
        <div class="zz-nl__glow" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-5 py-14 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-400">Newsletter</p>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $config['title'] ?: 'Market updates in your inbox' }}</h2>
                @if (filled($config['text'] ?? ''))
                    <p class="mt-3 max-w-lg text-slate-300">{{ $config['text'] }}</p>
                @endif
            </div>

            <div class="lg:col-span-6">
                @if ($nlMailchimp)
                    <form action="{{ $config['action_url'] }}" method="post" target="_blank" class="zz-nl__form">
                        <label for="newsletter-email" class="sr-only">Email address</label>
                        <input id="newsletter-email" type="email" name="EMAIL" required placeholder="Your email address" class="zz-nl__input">
                        <button type="submit" class="zz-nl__btn">{{ $config['button'] ?: 'Subscribe' }}</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('newsletter.subscribe') }}" data-full-reload
                          x-data="{ email: '', busy: false, done: @js(session('newsletter_success')), error: @js(session('newsletter_error')),
                                    async send() {
                                        this.busy = true; this.error = null;
                                        try {
                                            const r = await fetch(this.$el.action, { method: 'POST', body: new FormData(this.$el), headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                                            const j = await r.json().catch(() => ({}));
                                            if (r.ok && j.ok) { this.done = j.message; this.email = '' } else { this.error = j.message || 'Something went wrong. Please try again.' }
                                        } catch (e) { this.error = 'Something went wrong. Please check your connection and try again.' }
                                        this.busy = false;
                                    } }"
                          x-on:submit.prevent="send()">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        <div x-show="! done" class="zz-nl__form">
                            <label for="newsletter-email" class="sr-only">Email address</label>
                            <input id="newsletter-email" type="email" name="email" x-model="email" required maxlength="190" placeholder="Your email address" class="zz-nl__input" autocomplete="email">
                            <button type="submit" class="zz-nl__btn" :disabled="busy">
                                <span x-text="busy ? 'Subscribing...' : @js($config['button'] ?: 'Subscribe')">{{ $config['button'] ?: 'Subscribe' }}</span>
                            </button>
                        </div>
                        <p x-show="error" x-cloak x-text="error" class="mt-3 text-sm font-medium text-red-300" role="alert"></p>
                        <div x-show="done" x-cloak class="zz-nl__done" role="status">
                            <span class="zz-nl__tick" aria-hidden="true">✓</span>
                            <span x-text="done"></span>
                        </div>
                        <p x-show="! done" class="mt-3 text-xs text-slate-400">No spam. Unsubscribe any time. See our <a href="{{ route('privacy') }}" class="underline underline-offset-2 hover:text-white">Privacy Policy</a>.</p>
                    </form>
                @endif
            </div>
        </div>
    </section>
    <style>
        .zz-nl__glow { position: absolute; right: -10rem; top: -10rem; width: 28rem; height: 28rem; border-radius: 999px; background: radial-gradient(closest-side, rgb(226 178 48 / .22), transparent); pointer-events: none; }
        .zz-nl__form { display: flex; flex-direction: column; gap: .75rem; }
        @media (min-width: 640px) { .zz-nl__form { flex-direction: row; } }
        .zz-nl__input { flex: 1; min-width: 0; height: 52px; padding: 0 1.1rem; background: #fff; border: 2px solid #fff; border-radius: 2px; color: #0e0f12; font-size: 15px; font-weight: 500; outline: none; box-shadow: 0 10px 30px -12px rgb(0 0 0 / .5); transition: border-color .2s, box-shadow .2s; -webkit-appearance: none; appearance: none; }
        .zz-nl__input::placeholder { color: #8a8f98; font-weight: 400; }
        .zz-nl__input:focus { border-color: #e2b230; box-shadow: 0 0 0 4px rgb(226 178 48 / .3); }
        .zz-nl__btn { height: 52px; padding: 0 1.6rem; border-radius: 2px; background: #e2b230; color: #0e0f12; font-weight: 600; font-size: 15px; white-space: nowrap; transition: background .2s, transform .2s; cursor: pointer; }
        .zz-nl__btn:hover { background: #f0c64a; }
        .zz-nl__btn:disabled { opacity: .7; cursor: wait; }
        .zz-nl__done { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.1rem; border: 1px solid rgb(226 178 48 / .5); background: rgb(226 178 48 / .1); font-weight: 600; }
        .zz-nl__tick { display: flex; width: 1.75rem; height: 1.75rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 999px; background: #e2b230; color: #0e0f12; font-size: .85rem; }
    </style>
@endif
