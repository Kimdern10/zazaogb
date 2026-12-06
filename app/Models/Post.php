<?php

namespace App\Models;

use App\Support\RichText;
use App\Support\StockPhotos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * A news article or market update.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $body
 * @property string|null $image
 * @property Carbon|null $published_at
 * @property bool $is_published
 */
class Post extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'image', 'published_at', 'is_published'];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhereDate('published_at', '<=', now()))
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * Latest published posts; empty if the table doesn't exist yet.
     *
     * @return Collection<int, Post>
     */
    public static function latestPublished(int $limit = 3): Collection
    {
        try {
            return self::query()->published()->limit($limit)->get();
        } catch (\Throwable) {
            return new Collection;
        }
    }

    public function imageUrl(): string
    {
        return $this->image ? asset($this->image) : (string) StockPhotos::section('banner', 1200);
    }

    /** Smaller copy for news cards; the full photo is used on the post page itself. */
    public function thumbUrl(int $width = 720): string
    {
        return $this->image ? (\App\Support\Thumbnails::url($this->image, $width) ?? $this->imageUrl()) : (string) StockPhotos::section('banner', 800);
    }

    public function dateLabel(): string
    {
        return ($this->published_at ?? $this->created_at)?->format('j F Y') ?? '';
    }

    /**
     * @return array<int, string>
     */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $this->body) ?: [])));
    }

    /**
     * The body as safe HTML for the website (works for editor content and older plain text).
     */
    public function bodyHtml(): string
    {
        return RichText::toHtml($this->body);
    }
}
