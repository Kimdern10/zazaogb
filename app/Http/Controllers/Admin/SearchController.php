<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * The search box in the admin top bar: looks through enquiries, products and news.
 */
class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';

        $enquiries = $products = $posts = new Collection;

        if ($q !== '') {
            $enquiries = Enquiry::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('company', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhere('product', 'like', $like)->orWhere('country', 'like', $like)
                ->orWhere('message', 'like', $like))->latest()->limit(25)->get();

            $products = Product::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('summary', 'like', $like))
                ->orderBy('name')->limit(25)->get();

            try {
                $posts = Post::where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
                    ->latest()->limit(25)->get();
            } catch (\Throwable) {
                $posts = new Collection;
            }
        }

        return view('admin.search', compact('q', 'enquiries', 'products', 'posts'));
    }
}
