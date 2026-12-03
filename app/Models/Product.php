<?php

namespace App\Models;

use App\Support\RichText;
use App\Support\StockPhotos;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $category
 * @property string|null $summary
 * @property string|null $description
 * @property string|null $characteristics
 * @property string|null $applications
 * @property string|null $sourcing
 * @property string|null $image
 * @property string|null $spec_sheet
 * @property int $sort_order
 * @property bool $is_published
 */
class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'category', 'summary', 'description', 'characteristics',
        'applications', 'sourcing', 'image', 'spec_sheet', 'sort_order', 'is_published',
    ];

    /**
     * Groups used for the filter tabs on the Metals & Minerals page.
     */
    /**
     * Product groups, editable in Admin → Company & Theme → Product groups (key => label).
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return once(fn () => collect(Setting::list('product_groups'))
            ->filter(fn ($g) => filled($g['key'] ?? null) && filled($g['label'] ?? null))
            ->mapWithKeys(fn ($g) => [$g['key'] => $g['label']])
            ->all() ?: self::CATEGORIES);
    }

    /** Original groups, used if the list is ever empty. */
    public const CATEGORIES = [
        'precious' => 'Precious Metals',
        'base' => 'Base Metals',
        'critical' => 'Critical Minerals',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Published products for menus and footers (loaded once per request).
     *
     * @return Collection<int, Product>
     */
    public static function menu(): Collection
    {
        return once(function () {
            try {
                return self::query()->published()->get();
            } catch (\Throwable) {
                return new Collection;
            }
        });
    }

    /**
     * Description split into paragraphs (separated by a blank line).
     *
     * @return array<int, string>
     */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $this->description) ?: [])));
    }

    /**
     * @return array<int, string>
     */
    public function characteristicList(): array
    {
        return static::splitList($this->characteristics);
    }

    /**
     * @return array<int, string>
     */
    public function applicationList(): array
    {
        return static::splitList($this->applications);
    }

    /**
     * Items separated by "•" or new lines.
     *
     * @return array<int, string>
     */
    public static function splitList(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\s*(?:•|\R)\s*/u', (string) $value) ?: [])));
    }

    public function categoryLabel(): string
    {
        return static::categories()[$this->category] ?? 'Metals & Minerals';
    }

    /**
     * The product's own photo, or a free stock photo until one is uploaded.
     */
    public function imageUrl(): ?string
    {
        return $this->image ? asset($this->image) : StockPhotos::product($this->name);
    }

    /**
     * Web address of the product's spec sheet (PDF), if one was uploaded.
     */
    public function specSheetUrl(): ?string
    {
        return $this->spec_sheet && is_file(public_path($this->spec_sheet)) ? asset($this->spec_sheet) : null;
    }

    public function hasOwnPhoto(): bool
    {
        return (bool) $this->image;
    }

    /**
     * Chemical symbol shown on product tiles that have no photo.
     */
    public function symbol(): string
    {
        $map = [
            'gold' => 'Au', 'copper' => 'Cu', 'millberry' => 'Cu', 'alumin' => 'Al',
            'titanium' => 'Ti', 'lithium' => 'Li', 'magnesium' => 'Mg', 'manganese' => 'Mn',
            'silver' => 'Ag', 'chrome' => 'Cr', 'iron' => 'Fe', 'zinc' => 'Zn', 'tin' => 'Sn', 'lead' => 'Pb',
            'nickel' => 'Ni', 'cobalt' => 'Co',
        ];

        foreach ($map as $needle => $symbol) {
            if (Str::contains(Str::lower($this->name), $needle)) {
                return $symbol;
            }
        }

        return Str::upper(Str::substr($this->name, 0, 2));
    }

    /**
     * Colour of the glow on product tiles that have no photo.
     */
    public function tileColor(): string
    {
        $name = Str::lower($this->name);

        return match (true) {
            Str::contains($name, 'gold') => '#f2b835',
            Str::contains($name, ['copper', 'millberry']) => '#e0773a',
            Str::contains($name, 'alumin') => '#b8c4d6',
            Str::contains($name, 'titanium') => '#8fa3b8',
            Str::contains($name, 'lithium') => '#e88fb0',
            Str::contains($name, 'magnesium') => '#d9dde3',
            Str::contains($name, 'manganese') => '#a38b7a',
            default => '#f2b835',
        };
    }

    /**
     * Tailwind gradient used on product tiles that have no photo.
     */
    public function accent(): string
    {
        $name = Str::lower($this->name);

        return match (true) {
            Str::contains($name, 'gold') => 'from-yellow-200 via-amber-500 to-yellow-800',
            Str::contains($name, ['copper', 'millberry']) => 'from-orange-200 via-orange-600 to-amber-950',
            Str::contains($name, 'alumin') => 'from-slate-100 via-slate-400 to-slate-700',
            Str::contains($name, 'titanium') => 'from-zinc-200 via-zinc-500 to-zinc-900',
            Str::contains($name, 'lithium') => 'from-stone-100 via-rose-300 to-stone-700',
            Str::contains($name, 'magnesium') => 'from-gray-100 via-gray-400 to-gray-700',
            Str::contains($name, 'manganese') => 'from-stone-300 via-stone-600 to-neutral-950',
            default => 'from-yellow-200 via-amber-500 to-yellow-800',
        };
    }

    /**
     * The description as safe HTML for the website (works for editor content and older plain text).
     */
    public function descriptionHtml(): string
    {
        return RichText::toHtml($this->description);
    }
}
