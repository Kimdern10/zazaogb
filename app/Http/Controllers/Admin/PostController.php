<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\ImageOptimizer;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.posts.index', [
            'posts' => Post::orderByDesc('published_at')->orderByDesc('id')->paginate(in_array($request->integer('per_page'), [10, 20, 50, 100], true) ? $request->integer('per_page') : 20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['is_published' => true, 'published_at' => now()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = new Post;
        $this->save($request, $post);

        return redirect()->route('admin.posts.index')->with('status', "\"{$post->title}\" was published.");
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->save($request, $post);

        return redirect()->route('admin.posts.index')->with('status', "\"{$post->title}\" was updated.");
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', "\"{$post->title}\" was moved to the Trash.");
    }

    private function save(Request $request, Post $post): void
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title', ''))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'alpha_dash', 'max:220', Rule::unique('posts', 'slug')->ignore($post->id)],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'body' => ['nullable', 'string', 'max:100000'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        unset($data['image']);
        $data['body'] = RichText::clean($data['body'] ?? null);

        if ($request->boolean('remove_image')) {
            static::deleteImage($post->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $saved = ImageOptimizer::store($request->file('image'), 'uploads/news', $data['slug'].'-'.time());
            static::deleteImage($post->image);
            $data['image'] = $saved;
        }

        $post->fill($data)->save();
    }

    public static function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
