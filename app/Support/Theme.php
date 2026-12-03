<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Colour themes for the website and admin panel. The admin picks one under
 * Admin → Company & Theme. The whole website uses this one colour for its accents.
 */
class Theme
{
    /**
     * @return array<string, array{label: string, shades: array<string, string>}>
     */
    public static function all(): array
    {
        return [
            'gold' => [
                'label' => 'Logo Gold',
                'shades' => ['50' => '#fdf8e8', '100' => '#faefc8', '200' => '#f4df95', '300' => '#ecc95c', '400' => '#e2b230', '500' => '#e2b230', '600' => '#9a7210', '700' => '#7a5b0c', '800' => '#634a0d', '900' => '#5a4212', '950' => '#332407'],
            ],
        ];
    }

    public static function current(): string
    {
        return 'gold';
    }

    /**
     * Inline CSS variables for the <html> tag.
     */
    public static function cssVariables(): string
    {
        return collect(static::all()[static::current()]['shades'])
            ->map(fn (string $hex, string $shade) => "--brand-{$shade}: {$hex}")
            ->implode('; ');
    }

    public static function primaryHex(): string
    {
        return static::all()[static::current()]['shades']['600'];
    }
}
