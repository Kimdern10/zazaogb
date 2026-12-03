<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Admin → Trash: everything deleted from Products, News, Enquiries and Gallery.
 * Items can be restored, or deleted for good (which also removes their uploaded photo).
 */
class TrashController extends Controller
{
    /** type => [model, plural label, icon] */
    public const TYPES = [
        'products' => [Product::class, 'Products', 'cube'],
        'posts' => [Post::class, 'News', 'document'],
        'enquiries' => [Enquiry::class, 'Enquiries', 'inbox'],
        'gallery' => [GalleryImage::class, 'Gallery photos', 'photo'],
    ];

    public function index(Request $request): View
    {
        $groups = collect(self::TYPES)->map(fn (array $type, string $key) => [
            'key' => $key,
            'label' => $type[1],
            'icon' => $type[2],
            'items' => $this->trashed($key),
        ]);

        $tab = $request->query('type');

        return view('admin.trash.index', [
            'groups' => $groups,
            'tab' => array_key_exists((string) $tab, self::TYPES) ? $tab : 'all',
            'total' => $groups->sum(fn ($g) => $g['items']->count()),
        ]);
    }

    public function restore(string $type, int $id): RedirectResponse
    {
        $item = $this->find($type, $id);
        $item->restore(); // @phpstan-ignore method.notFound (every Trash type uses SoftDeletes)

        return back()->with('status', $this->title($type, $item).' was restored.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $item = $this->find($type, $id);
        $this->forceDelete($type, $item);

        return back()->with('status', $this->title($type, $item).' was deleted for good.');
    }

    public function empty(Request $request): RedirectResponse
    {
        $only = $request->input('type');
        $count = 0;

        foreach (array_keys(self::TYPES) as $type) {
            if ($only && $only !== 'all' && $only !== $type) {
                continue;
            }
            foreach ($this->trashed($type) as $item) {
                $this->forceDelete($type, $item);
                $count++;
            }
        }

        return back()->with('status', $count === 1 ? '1 item was deleted for good.' : "{$count} items were deleted for good.");
    }

    /**
     * Number of items in the Trash, for badges. Zero if the tables are not migrated yet.
     */
    public static function count(?string $type = null): int
    {
        try {
            return collect(self::TYPES)
                ->filter(fn ($t, $key) => $type === null || $key === $type)
                ->sum(fn (array $t) => $t[0]::onlyTrashed()->count());
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * @return Collection<int, covariant Model>
     */
    private function trashed(string $type): Collection
    {
        try {
            return self::TYPES[$type][0]::onlyTrashed()->latest('deleted_at')->get();
        } catch (\Throwable) {
            return collect();
        }
    }

    private function find(string $type, int $id): Model
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);

        return self::TYPES[$type][0]::onlyTrashed()->findOrFail($id);
    }

    private function forceDelete(string $type, Model $item): void
    {
        $photo = $item->getAttribute('image');
        if ($type === 'products') {
            ProductController::deleteImage($photo);
            ProductController::deleteImage($item->getAttribute('spec_sheet'));
        } elseif ($type === 'posts') {
            PostController::deleteImage($photo);
        } elseif ($type === 'gallery') {
            PostController::deleteImage($photo);
        }

        $item->forceDelete();
    }

    public static function title(string $type, Model $item): string
    {
        return match ($type) {
            'products' => (string) $item->getAttribute('name'),
            'posts' => '"'.$item->getAttribute('title').'"',
            'enquiries' => 'The enquiry from '.$item->getAttribute('name'),
            'gallery' => 'The photo',
            default => 'The item',
        };
    }
}
