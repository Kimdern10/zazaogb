<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Removes the long dashes (– and —) and spaced hyphens ( - ) from the website text saved in the admin,
 * e.g. "Education – supporting schools" becomes "Education: supporting schools".
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('settings')->whereNotNull('value')->get(['id', 'value']) as $row) {
            $clean = self::clean((string) $row->value);
            if ($clean !== $row->value) {
                DB::table('settings')->where('id', $row->id)->update(['value' => $clean, 'updated_at' => now()]);
            }
        }

        foreach (['posts' => ['title', 'excerpt', 'body'], 'products' => ['name', 'summary', 'description']] as $table => $columns) {
            if (! DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }
            $columns = array_values(array_filter($columns, fn (string $column) => DB::getSchemaBuilder()->hasColumn($table, $column)));
            foreach (DB::table($table)->get(['id', ...$columns]) as $row) {
                $changes = [];
                foreach ($columns as $column) {
                    if (is_string($row->{$column}) && ($clean = self::clean($row->{$column})) !== $row->{$column}) {
                        $changes[$column] = $clean;
                    }
                }
                if ($changes !== []) {
                    DB::table($table)->where('id', $row->id)->update($changes);
                }
            }
        }

    }

    /**
     * "Label – text" at the start of a line becomes "Label: text"; any other dash between words becomes a comma.
     */
    private static function clean(string $text): string
    {
        // A line with one dash after a short label ("Education – supporting...") gets a colon.
        $text = (string) preg_replace_callback('/^([ \t]*(?:[-*•][ \t]+)?[^\n–—:]{1,40}?)[ \t]+[–—][ \t]+(?=[^\n–—]*$)/mu', fn (array $match) => $match[1].': ', $text);
        // Every other dash between words becomes a comma (hyphenated words like "on-site" stay).
        $text = (string) preg_replace('/[ \t]+[–—][ \t]+/u', ', ', $text);
        $text = (string) preg_replace('/(?<=\w)[–—](?=\w)/u', '-', $text);
        $text = (string) preg_replace('/(?<=[A-Za-z])[ \t]+-[ \t]+(?=[A-Za-z])/u', ', ', $text);

        return $text;
    }

    public function down(): void
    {
        //
    }
};
