<x-layouts::app :title="__('Search')">
    @include('admin.partials.page-header', [
        'heading' => $q === '' ? 'Search' : 'Results for “'.$q.'”',
        'subheading' => 'Searches enquiries, products and news articles.',
    ])

    @if ($q === '')
        <div class="adm-card p-10 text-center text-slate-500">Type a name, company, email, product or word in the search box at the top.</div>
    @elseif ($enquiries->isEmpty() && $products->isEmpty() && $posts->isEmpty())
        <div class="adm-card p-10 text-center">
            <p class="font-semibold text-ink">Nothing found</p>
            <p class="mt-1 text-slate-500">Try a different or shorter word.</p>
        </div>
    @else
        <div class="space-y-6">
            @if ($enquiries->isNotEmpty())
                <div class="adm-card overflow-hidden">
                    <h2 class="border-b border-slate-100 px-5 py-4 text-[15px] font-semibold text-ink">Enquiries <span class="text-slate-400">({{ $enquiries->count() }})</span></h2>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($enquiries as $enquiry)
                            <li>
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-paper">
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-semibold text-ink">{{ $enquiry->name }} <span class="font-normal text-slate-400">· {{ $enquiry->company }}</span></span>
                                        <span class="block truncate text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($enquiry->message, 110) }}</span>
                                    </span>
                                    <span class="shrink-0 text-xs text-slate-400">{{ $enquiry->created_at->diffForHumans() }}</span>
                                    @unless ($enquiry->is_read)<span class="rounded-full bg-brand-400 px-2.5 py-1 text-[11px] font-bold text-ink">New</span>@endunless
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($products->isNotEmpty())
                <div class="adm-card overflow-hidden">
                    <h2 class="border-b border-slate-100 px-5 py-4 text-[15px] font-semibold text-ink">Products <span class="text-slate-400">({{ $products->count() }})</span></h2>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($products as $product)
                            <li>
                                <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-4 px-5 py-3 transition hover:bg-paper">
                                    <img src="{{ $product->imageUrl() }}" alt="" class="size-10 rounded-md object-cover">
                                    <span class="flex-1 font-semibold text-ink">{{ $product->name }}</span>
                                    <span class="text-xs text-slate-400">{{ $product->is_published ? 'Published' : 'Hidden' }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div class="adm-card overflow-hidden">
                    <h2 class="border-b border-slate-100 px-5 py-4 text-[15px] font-semibold text-ink">News <span class="text-slate-400">({{ $posts->count() }})</span></h2>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($posts as $post)
                            <li>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center gap-4 px-5 py-3 transition hover:bg-paper">
                                    <img src="{{ $post->imageUrl() }}" alt="" class="size-10 rounded-md object-cover">
                                    <span class="flex-1 truncate font-semibold text-ink">{{ $post->title }}</span>
                                    <span class="text-xs text-slate-400">{{ $post->dateLabel() }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif
</x-layouts::app>
