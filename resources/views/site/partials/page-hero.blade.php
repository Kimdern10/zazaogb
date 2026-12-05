{{-- Banner at the top of inner pages. Needs $heading; optional $eyebrow, $text, $crumbs (label => url), $photo (file name in public/images/site). --}}
<section class="relative isolate overflow-hidden bg-[#2a2d33]">
    <x-site-photo :name="$photo ?? 'banner'" fallback="hero" label="" eager class="absolute inset-0 -z-20 size-full" />
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-[#0a0c10]/80 via-[#0a0c10]/55 to-[#0a0c10]/20" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-5 py-20 text-white sm:py-24 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-white/75" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
            @foreach ($crumbs ?? [] as $crumbLabel => $crumbUrl)
                <span aria-hidden="true">/</span>
                @if ($crumbUrl)
                    <a href="{{ $crumbUrl }}" class="transition hover:text-white">{{ $crumbLabel }}</a>
                @else
                    <span class="text-white">{{ $crumbLabel }}</span>
                @endif
            @endforeach
        </nav>
        @isset($eyebrow)
            <p class="mt-10 text-xs font-semibold uppercase tracking-[0.2em] text-brand-400 sm:text-sm">{{ $eyebrow }}</p>
        @endisset
        <h1 class="mt-4 max-w-4xl text-4xl font-semibold leading-[1.06] tracking-tight sm:text-5xl lg:text-6xl">{{ $heading }}</h1>
        @isset($text)
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/90">{{ $text }}</p>
        @endisset
    </div>
</section>
