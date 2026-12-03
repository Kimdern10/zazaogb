{{-- Live metal prices strip. Base metals: London Metal Exchange (LME) prices from Metals.dev, or typed in by the admin. --}}
@php
    $mp = \App\Support\MetalPrices::get($config);
    $mpItems = $mp['items'];
    $mpDark = ($config['style'] ?? 'dark') === 'dark';
    $mpUpdated = $mp['updated'] ? \Carbon\Carbon::parse($mp['updated']) : null;
    $mpLabel = trim($config['label'] ?? '') ?: 'LME';
@endphp
@if ($mpItems)
    <div @class(['zz-mp', 'zz-mp--light' => ! $mpDark]) role="region" aria-label="Metal prices">
        <div class="zz-mp__tag">
            <span class="zz-mp__dot" aria-hidden="true"></span>
            <span class="zz-mp__tag-main">{{ $mpLabel }}</span>
            <span class="zz-mp__tag-sub">Metal prices</span>
        </div>
        <div class="zz-mp__viewport">
            <div class="zz-mp__track" style="--zz-mp-speed: {{ max(25, count($mpItems) * 7) }}s">
                @foreach ([1, 2] as $copy)
                    <ul class="zz-mp__list" @if ($copy === 2) aria-hidden="true" @endif>
                        @foreach ($mpItems as $item)
                            <li class="zz-mp__item">
                                <span class="zz-mp__name">{{ $item['name'] }}</span>
                                <span class="zz-mp__price">{{ $item['price'] }}@if ($item['unit'])<span class="zz-mp__unit">/{{ $item['unit'] }}</span>@endif</span>
                                @if ($item['change'] !== null)
                                    <span @class(['zz-mp__chg', 'is-up' => $item['change'] > 0, 'is-down' => $item['change'] < 0])>
                                        {{ $item['change'] > 0 ? '▲' : ($item['change'] < 0 ? '▼' : '•') }} {{ number_format(abs($item['change']), 2) }}%
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
        @if (! empty($mp['demo']))
            <div class="zz-mp__meta zz-mp__meta--demo" title="Test mode: these are sample prices, not real market prices.">Sample<span class="zz-mp__wide">&nbsp;prices</span></div>
        @else
            <div class="zz-mp__meta" title="Indicative prices in US dollars. Base metals: London Metal Exchange (LME) cash prices. Not an offer to buy or sell.">
                Indicative @if ($mpUpdated)· {{ $mpUpdated->diffForHumans(short: true) }}@endif
            </div>
        @endif
    </div>
    <style>
        .zz-mp { --mp-bg: #0e0f12; --mp-line: rgb(255 255 255 / .08); --mp-name: #9ca3af; --mp-price: #fff; --mp-unit: #6b7280; --mp-up: #4ade80; --mp-down: #f87171;
            position: relative; display: flex; align-items: stretch; height: 40px; background: var(--mp-bg); border-bottom: 1px solid var(--mp-line); font: 500 12.5px/1 Inter, ui-sans-serif, system-ui, sans-serif; overflow: hidden; }
        .zz-mp--light { --mp-bg: #fff; --mp-line: #e7e5df; --mp-name: #64748b; --mp-price: #0e0f12; --mp-unit: #94a3b8; --mp-up: #16a34a; --mp-down: #dc2626; }
        .zz-mp__tag { position: relative; z-index: 2; display: flex; flex-shrink: 0; align-items: center; gap: .55rem; padding: 0 1rem 0 1.1rem; background: #e2b230; color: #0e0f12; }
        .zz-mp__tag::after { content: ''; position: absolute; right: -14px; top: 0; bottom: 0; width: 14px; background: #e2b230; clip-path: polygon(0 0, 100% 50%, 0 100%); }
        .zz-mp__dot { width: 6px; height: 6px; border-radius: 99px; background: #0e0f12; animation: zz-mp-pulse 2s ease-in-out infinite; }
        .zz-mp__tag-main { font-weight: 700; letter-spacing: .14em; text-transform: uppercase; font-size: 11.5px; }
        .zz-mp__tag-sub { font-weight: 600; font-size: 11.5px; opacity: .7; }
        .zz-mp__viewport { position: relative; flex: 1; min-width: 0; overflow: hidden; padding-left: 14px;
            -webkit-mask-image: linear-gradient(90deg, transparent, #000 40px, #000 calc(100% - 60px), transparent); mask-image: linear-gradient(90deg, transparent, #000 40px, #000 calc(100% - 60px), transparent); }
        .zz-mp__track { display: flex; width: max-content; height: 100%; animation: zz-mp-scroll var(--zz-mp-speed, 40s) linear infinite; }
        .zz-mp:hover .zz-mp__track { animation-play-state: paused; }
        .zz-mp__list { display: flex; align-items: center; margin: 0; padding: 0; list-style: none; }
        .zz-mp__item { display: flex; align-items: baseline; gap: .5rem; padding: 0 1.6rem; white-space: nowrap; border-right: 1px solid var(--mp-line); }
        .zz-mp__name { color: var(--mp-name); font-size: 11px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }
        .zz-mp__price { color: var(--mp-price); font-weight: 600; font-variant-numeric: tabular-nums; }
        .zz-mp__unit { color: var(--mp-unit); font-weight: 500; margin-left: 1px; }
        .zz-mp__chg { font-size: 11.5px; font-weight: 600; font-variant-numeric: tabular-nums; color: var(--mp-name); }
        .zz-mp__chg.is-up { color: var(--mp-up); }
        .zz-mp__chg.is-down { color: var(--mp-down); }
        .zz-mp__meta { display: none; flex-shrink: 0; align-items: center; padding: 0 1rem; color: var(--mp-unit); font-size: 11px; border-left: 1px solid var(--mp-line); cursor: help; }
        .zz-mp__meta--demo { display: flex; color: #e2b230; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; font-size: 10.5px; }
        @media (min-width: 900px) { .zz-mp__meta { display: flex; } }
        @media (max-width: 640px) { .zz-mp__tag-sub, .zz-mp__wide { display: none; } .zz-mp__item { padding: 0 1.1rem; } .zz-mp__tag { padding: 0 .8rem 0 .9rem; } .zz-mp__meta { padding: 0 .75rem; } }
        @keyframes zz-mp-scroll { to { transform: translateX(-50%); } }
        @keyframes zz-mp-pulse { 50% { opacity: .35; } }
        @media (prefers-reduced-motion: reduce) { .zz-mp__track { animation: none; } .zz-mp__viewport { overflow-x: auto; } .zz-mp__list[aria-hidden] { display: none; } }
    </style>
@endif
