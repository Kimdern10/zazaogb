<x-layouts::app :title="__('News')">
    @include('admin.partials.page-header', [
        'heading' => 'News & market updates',
        'trash' => 'posts',
        'subheading' => 'Articles shown on the News page and the home page. The newest three appear on the home page.',
        'actions' => '<a href="'.route('admin.posts.create').'" class="adm-btn-primary"><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Write an article</a>',
    ])

    @include('admin.partials.status')

    <div class="adm-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="adm-th">Article</th>
                        <th class="adm-th">Date</th>
                        <th class="adm-th">Status</th>
                        <th class="adm-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="adm-td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $post->imageUrl() }}" alt="" class="size-11 rounded-md object-cover ring-1 ring-slate-200">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="block max-w-md truncate font-bold text-ink hover:underline decoration-brand-400 decoration-2 underline-offset-4">{{ $post->title }}</a>
                                        <p class="truncate text-xs text-slate-400">/news/{{ $post->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="adm-td text-slate-600">{{ $post->dateLabel() }}</td>
                            <td class="adm-td">
                                @if ($post->is_published)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-ink"><span class="size-1.5 rounded-full bg-brand-500"></span> Published</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500"><span class="size-1.5 rounded-full bg-slate-400"></span> Draft</span>
                                @endif
                            </td>
                            <td class="adm-td">
                                <div class="flex justify-end gap-1.5">
                                    @if ($post->is_published)
                                        <a href="{{ route('news.show', $post) }}" target="_blank" class="adm-btn-secondary adm-btn-sm" title="View on website"><x-svg-icon name="eye" class="size-4" /></a>
                                    @endif
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="adm-btn-secondary adm-btn-sm"><x-svg-icon name="pencil" class="size-4" /> Edit</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="The article will move to the Trash. You can restore it from there." data-confirm-title="Delete this article?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn-danger adm-btn-sm" title="Delete"><x-svg-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <span class="mx-auto flex size-14 items-center justify-center rounded-lg bg-slate-100 text-slate-400"><x-svg-icon name="document" class="size-7" /></span>
                                <p class="mt-4 font-bold text-ink">No articles yet</p>
                                <p class="mt-1 text-sm text-slate-500">The News section stays hidden on your website until you publish one.</p>
                                <a href="{{ route('admin.posts.create') }}" class="adm-btn-primary mt-4">Write your first article</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $posts, 'label' => 'articles'])
</x-layouts::app>
