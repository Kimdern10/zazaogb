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

    /**
     * Gallery photos in display order; empty if the table doesn't exist yet.
     *
     * @return Collection<int, GalleryImage>
     */
    public static function ordered(): Collection
    {
        try {
            return static::query()->orderBy('sort_order')->orderByDesc('id')->get();
        } catch (\Throwable) {
            return new Collection;
        }
    }
}
