<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $image
 * @property string|null $caption
 * @property int $sort_order
 */
class GalleryImage extends Model
{
    use SoftDeletes;

    protected $fillable = ['image', 'caption', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function url(): string
    {
        return asset($this->image);
    }

    /** Smaller copy for the gallery grid (the full photo still opens when clicked). */
    public function thumbUrl(int $width = 640): string
    {
        return \App\Support\Thumbnails::url($this->image, $width) ?? $this->url();
    }

    /**
     * Gallery photos in display order; empty if the table doesn't exist yet.
     *
     * @return Collection<int, GalleryImage>
     */
    public static function ordered(): Collection
    {
        try {
            return self::query()->orderBy('sort_order')->orderByDesc('id')->get();
        } catch (\Throwable) {
            return new Collection;
        }
    }
}
