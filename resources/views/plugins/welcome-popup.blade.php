{{-- Welcome popup: shown once per visitor (remembered in the browser). --}}
@php $popupDelay = max(0, (int) ($config['delay'] ?? 8)); @endphp
<div x-data="{ open: false,
              init() { try { if (localStorage.getItem('zaza-popup-seen')) return } catch (e) {} setTimeout(() => this.open = true, {{ $popupDelay * 1000 }}) },
              close() { this.open = false; try { localStorage.setItem('zaza-popup-seen', '1') } catch (e) {} } }"
     x-on:keydown.escape.window="close()">
    <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[90] flex items-center justify-center bg-ink/50 p-4" x-on:click.self="close()" role="dialog" aria-modal="true">
        <div x-show="open" x-transition class="relative w-full max-w-md border-t-4 border-brand-400 bg-white p-8 shadow-2xl">
            <button type="button" x-on:click="close()" class="absolute right-3 top-3 flex size-9 items-center justify-center text-slate-500 hover:text-ink" aria-label="Close"><x-svg-icon name="x" class="size-5" /></button>
            <h2 class="pr-8 text-2xl font-semibold tracking-tight text-ink">{{ $config['title'] ?? '' }}</h2>
            <p class="mt-3 leading-relaxed text-slate-600">{{ $config['message'] ?? '' }}</p>
            @if (filled($config['button'] ?? null))
                <a href="{{ $config['link'] ?: '#enquiry' }}" x-on:click="close()" class="btn-gold mt-6 w-full">{{ $config['button'] }}</a>
            @endif
        </div>
    </div>
</div>
