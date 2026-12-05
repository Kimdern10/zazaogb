<x-layouts::site :title="$product->name" :description="$product->summary" :image="$product->imageUrl()">
    {{-- Product hero --}}
    <section class="border-b border-line bg-paper">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-16 pt-12 sm:pt-16 lg:grid-cols-2 lg:px-8">
            <div>
                <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('metals.index') }}" class="hover:text-ink">Products</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-ink">{{ $product->name }}</span>
                </nav>
                <p class="kicker mt-10">{{ $product->categoryLabel() }} &middot; {{ $product->symbol() }}</p>
                <h1 class="mt-5 text-4xl font-semibold leading-[1.06] tracking-tight text-ink sm:text-5xl lg:text-6xl">{{ $product->name }}</h1>
                @if ($product->summary)
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">{{ $product->summary }}</p>
                @endif
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="#enquiry" class="btn-primary">Request a Quote <x-svg-icon name="arrow-right" class="size-4" /></a>
                    <a href="#details" class="btn-light">Specifications</a>
                    @if ($specSheet = $product->specSheetUrl())
                        <a href="{{ $specSheet }}" target="_blank" rel="noopener" download class="btn-light"><x-svg-icon name="document" class="size-4" /> Spec sheet (PDF)</a>
                    @endif
                </div>
            </div>
            <div class="border border-line bg-white">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" fetchpriority="high" decoding="async" class="aspect-[4/3] w-full object-cover">
                @else
                    <div class="metal-tile flex aspect-[4/3] items-center justify-center" style="--tile: {{ $product->tileColor() }}">
                        <span class="text-[8rem] font-semibold leading-none text-ink">{{ $product->symbol() }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section id="details" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-14 px-5 lg:grid-cols-12 lg:px-8">
            <article class="lg:col-span-8">
                <p class="kicker">Overview</p>
                <div class="rich-text mt-6 text-lg leading-relaxed text-slate-600">{!! $product->descriptionHtml() !!}</div>

                @if ($product->characteristicList())
                    <h2 class="mt-16 text-2xl font-semibold tracking-tight text-ink">Key characteristics</h2>
                    <ul class="mt-6 grid border-t border-line sm:grid-cols-2 sm:gap-x-10">
                        @foreach ($product->characteristicList() as $item)
                            <li class="flex items-center gap-4 border-b border-line py-4">
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-400"><x-svg-icon name="check" class="size-4 text-ink" stroke="2.5" /></span>
                                <span class="font-medium text-ink">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($product->applicationList())
                    <h2 class="mt-16 text-2xl font-semibold tracking-tight text-ink">Major applications</h2>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($product->applicationList() as $item)
                            <span class="border border-line px-4 py-2 text-sm font-medium text-ink">{{ $item }}</span>
                        @endforeach
                    </div>
                @endif

                @if ($product->sourcing)
                    <div class="mt-16 border-l-4 border-brand-500 bg-paper p-8 sm:p-10">
                        <p class="kicker">Sourcing</p>
                        <p class="mt-6 text-xl leading-relaxed text-ink">{{ $product->sourcing }}</p>
                        <a href="#enquiry" class="btn-primary mt-8">Enquire about {{ $product->name }}</a>
                    </div>
                @endif
            </article>

            <aside class="space-y-6 lg:col-span-4 lg:sticky lg:top-28 lg:self-start">
                <div class="border border-line">
                    <p class="border-b border-line px-5 py-4 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Other products</p>
                    <ul class="divide-y divide-line">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ route('metals.show', $other) }}" class="group flex items-center gap-3 px-5 py-3 transition hover:bg-paper">
                                    <span class="metal-tile flex size-9 items-center justify-center text-xs font-semibold" style="--tile: {{ $other->tileColor() }}">{{ $other->symbol() }}</span>
                                    <span class="flex-1 text-sm font-semibold text-ink">{{ $other->name }}</span>
                                    <x-svg-icon name="chevron-right" class="size-4 text-slate-300 transition group-hover:text-ink" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-paper p-6">
                    <h3 class="text-xl font-semibold text-ink">Need {{ $product->name }}?</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Share your specification, quantity and destination and we'll get back to you.</p>
                    <a href="#enquiry" class="btn-primary mt-5 w-full">Get a Quote</a>
                    @if ($product->specSheetUrl())
                        <a href="{{ $product->specSheetUrl() }}" target="_blank" rel="noopener" download class="btn-light mt-3 w-full"><x-svg-icon name="document" class="size-4" /> Download spec sheet</a>
                    @endif
                </div>
                @include('plugins._slot', ['pluginSlot' => 'ad-product'])
            </aside>
        </div>
    </section>

    @include('site.partials.enquiry-form', ['selected' => $product->name])
</x-layouts::site>
