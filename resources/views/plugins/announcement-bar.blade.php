@if (filled($config['text'] ?? ''))
    <div class="zz-announce bg-brand-500 px-4 py-2 text-center text-sm font-medium text-brand-950">
        {{ $config['text'] }}
        @if (filled($config['link'] ?? ''))
            <a href="{{ $config['link'] }}" class="ml-2 font-bold underline underline-offset-2">{{ $config['link_text'] ?: 'Learn more' }} &rarr;</a>
        @endif
    </div>
@endif
@once
    <style>.zz-announce{border-bottom:1px solid rgb(0 0 0 / .1);line-height:1.4}@media (max-width:639px){.zz-announce{font-size:13px;padding-top:.45rem;padding-bottom:.45rem}}</style>
@endonce
