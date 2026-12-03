<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

/**
 * Text from the admin's rich text editor.
 *
 * clean():  keeps only safe formatting (headings, bold, lists, links, quotes...) so nothing harmful
 *           can be saved, even by mistake.
 * toHtml(): what the website prints. Older plain-text content (paragraphs separated by a blank line)
 *           is turned into paragraphs, so nothing written before the editor existed breaks.
 */
class RichText
{
    /** tag => allowed attributes */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'h2' => [], 'h3' => [], 'h4' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'ul' => [], 'ol' => [], 'li' => ['data-list'],
        'blockquote' => [], 'pre' => [], 'code' => [],
        'a' => ['href', 'target', 'rel'],
        'span' => [], 'sub' => [], 'sup' => [], 'hr' => [],
    ];

    public static function isHtml(?string $text): bool
    {
        return (bool) preg_match('/<(p|h[1-6]|ul|ol|li|strong|em|br|blockquote|a)\b/i', (string) $text);
    }

    public static function clean(?string $html): ?string
    {
        $html = trim((string) $html);
        if ($html === '' || preg_replace('/<p>(<br\s*\/?>|\s|&nbsp;)*<\/p>/i', '', $html) === '') {
            return null;
        }
        if (! static::isHtml($html)) {
            return $html;
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="rt-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementById('rt-root');
        if (! $root) {
            return strip_tags($html);
        }
        static::scrub($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out) ?: null;
    }

    protected static function scrub(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math'], true)) {
                    $node->removeChild($child);

                    continue;
                }

                static::scrub($child);

                if (! array_key_exists($tag, self::ALLOWED)) {
                    // Unknown tag: keep its text, drop the tag.
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);

                    continue;
                }

                foreach (iterator_to_array($child->attributes) as $attr) {
                    if (! in_array($attr->name, self::ALLOWED[$tag], true)) {
                        $child->removeAttribute($attr->name);
                    }
                }

                if ($tag === 'a') {
                    $href = trim($child->getAttribute('href'));
                    if (! preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $href)) {
                        $child->removeAttribute('href');
                    }
                    if (preg_match('#^https?://#i', $href) && ! str_starts_with($href, url('/'))) {
                        $child->setAttribute('target', '_blank');
                        $child->setAttribute('rel', 'noopener');
                    }
                }
            }
        }
    }

    public static function toHtml(?string $text): string
    {
        $text = (string) $text;
        if (trim($text) === '') {
            return '';
        }
        if (static::isHtml($text)) {
            return (string) static::clean($text);
        }

        return collect(preg_split('/\R\s*\R/', $text) ?: [])
            ->map(fn ($p) => trim($p))
            ->filter()
            ->map(fn ($p) => '<p>'.nl2br(e($p)).'</p>')
            ->implode("\n");
    }

    /** Plain text, e.g. for search results and previews. */
    public static function plain(?string $text, int $limit = 0): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '</li>', '</h2>', '</h3>'], ' ', (string) $text)))));

        return $limit ? Str::limit($plain, $limit) : $plain;
    }
}
