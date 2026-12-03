{{-- Certifications & Licences (plugin). Printed on the About and/or Home page. --}}
@php
    $certPage = request()->routeIs('home') ? 'home' : 'about';
    $certShowOn = $config['show_on'] ?? 'about';
    $certItems = \App\Support\PluginRegistry::rows($config, 'items');
@endphp
@if ($certItems && ($certShowOn === 'both' || $certShowOn === $certPage))
    <section class="border-t border-line bg-paper py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7" data-reveal x-data x-intersect.once="$el.classList.add('is-visible')">
                    @if (filled($config['kicker'] ?? ''))<p class="kicker">{{ $config['kicker'] }}</p>@endif
                    <h2 class="section-title mt-6">{{ $config['title'] ?: 'Licences & certifications' }}</h2>
                </div>
                @if (filled($config['intro'] ?? ''))
                    <p class="text-lg leading-relaxed text-slate-600 lg:col-span-5">{{ $config['intro'] }}</p>
                @endif
            </div>

            <div class="mt-14 grid gap-px overflow-hidden border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($certItems as $cert)
                    @php
                        $certFile = trim($cert['file'] ?? '');
                        $certUrl = $certFile === '' ? null : (preg_match('~^https?://~i', $certFile) ? $certFile : asset(ltrim($certFile, '/')));
                        $certIsPdf = $certFile !== '' && str_ends_with(strtolower(parse_url($certFile, PHP_URL_PATH) ?? ''), '.pdf');
                    @endphp
                    <div class="flex flex-col bg-white p-7">
                        <div class="flex items-start justify-between gap-4">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-brand-400 text-ink"><x-svg-icon name="shield" class="size-6" /></span>
                            @if (filled($cert['year'] ?? ''))
                                <span class="border border-line px-2.5 py-1 text-xs font-semibold text-slate-500">{{ $cert['year'] }}</span>
                            @endif
                        </div>
                        <h3 class="mt-6 text-lg font-semibold tracking-tight text-ink">{{ $cert['title'] }}</h3>
                        @if (filled($cert['issuer'] ?? ''))
                            <p class="mt-1 text-sm text-slate-500">{{ $cert['issuer'] }}</p>
                        @endif
                        @if (filled($cert['number'] ?? ''))
                            <p class="mt-4 font-mono text-xs tracking-wide text-slate-500">Ref: {{ $cert['number'] }}</p>
                        @endif
                        @if ($certUrl)
                            <a href="{{ $certUrl }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 self-start border-b-2 border-brand-500 pb-0.5 text-sm font-semibold text-ink transition hover:border-ink">
                                <x-svg-icon :name="$certIsPdf ? 'document' : 'photo'" class="size-4" /> View certificate
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
