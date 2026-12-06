<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Plugin;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Support\RichText;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', ['products' => Product::menu(), 'posts' => Post::latestPublished(3)]);
    }

    public function about(): View
    {
        return view('site.about');
    }

    public function values(): View
    {
        return view('site.values');
    }

    public function metals(): View
    {
        return view('site.metals.index', ['products' => Product::menu()]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_published, 404);

        return view('site.metals.show', [
            'product' => $product,
            'others' => Product::menu()->reject(fn (Product $p) => $p->is($product)),
        ]);
    }

    public function foundation(): View
    {
        return view('site.foundation');
    }

    public function gallery(): View
    {
        // 12 photos per page; the newest uploads appear first after the sort order.
        return view('site.gallery', ['images' => GalleryImage::query()->orderBy('sort_order')->orderByDesc('id')->paginate(12)]);
    }

    public function news(): View
    {
        return view('site.news.index', ['posts' => Post::query()->published()->paginate(9)]);
    }

    public function post(Post $post): View
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->lte(now())), 404);

        return view('site.news.show', [
            'post' => $post,
            'more' => Post::query()->published()->whereKeyNot($post->id)->limit(3)->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact');
    }

    public function privacy(): View
    {
        return $this->legal('Privacy Policy', 'privacy_text', 'How we collect, use and protect your information.');
    }

    public function terms(): View
    {
        return $this->legal('Terms of Use', 'terms_text', 'The rules for using this website.');
    }

    private function legal(string $title, string $key, string $intro): View
    {
        $company = Setting::get('company_name') ?: config('app.name');

        return view('site.legal', [
            'title' => $title,
            'intro' => $intro,
            'updated' => Setting::get('legal_updated'),
            'html' => str_replace('{company}', e($company), RichText::toHtml(Setting::get($key))),
        ]);
    }

    /**
     * sitemap.xml for Google, Bing and other search engines: every public page, product and article.
     */
    public function sitemap(): Response
    {
        /** @var Collection<int, array{loc: string, lastmod: string|null, priority: string}> $urls */
        $urls = collect(['home', 'about', 'values', 'metals.index', 'foundation', 'gallery', 'news.index', 'contact', 'privacy', 'terms'])
            ->map(fn (string $name) => ['loc' => route($name), 'lastmod' => null, 'priority' => $name === 'home' ? '1.0' : '0.7']);

        foreach (Product::menu() as $product) {
            $urls->push(['loc' => route('metals.show', $product), 'lastmod' => $product->updated_at?->toAtomString(), 'priority' => '0.8']);
        }
        foreach (Post::query()->published()->get() as $post) {
            $urls->push(['loc' => route('news.show', $post), 'lastmod' => $post->updated_at?->toAtomString(), 'priority' => '0.6']);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>'
                .($url['lastmod'] !== null ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '')
                .'<priority>'.$url['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * ads.txt: tells ad networks which accounts may sell ads on this site (Google AdSense plugin).
     */
    public function adsTxt(): Response
    {
        $config = Plugin::active('google-adsense') ?? [];
        $lines = [];
        if (preg_match('/^(?:ca-)?(pub-\d{10,20})$/', trim((string) ($config['publisher_id'] ?? '')), $match)) {
            $lines[] = 'google.com, '.$match[1].', DIRECT, f08c47fec0942fa0';
        }
        foreach (preg_split('/\R/', (string) ($config['ads_txt_extra'] ?? '')) ?: [] as $line) {
            $line = trim(strip_tags($line));
            if ($line !== '') {
                $lines[] = $line;
            }
        }

        abort_if($lines === [], 404);

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
