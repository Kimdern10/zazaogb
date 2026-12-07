<?php

namespace App\Support;

use App\Models\Plugin;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Checks an enquiry before it is saved (plugin: Spam Protection).
 *
 * The hidden "website" trap field is always checked. With the plugin on, the admin also
 * controls the per-visitor limit, the speed check, the link limit and blocked words/emails.
 */
class SpamGuard
{
    /**
     * Phrases used by "get your website on Google / SEO" sales spam, blocked when "Block SEO and
     * domain sales spam" is on. Real customers asking about metals never write these.
     */
    public const SEO_SPAM = [
        'search index', "google's search", 'google search results', 'search engine submission', 'submit your site',
        'submit your website', 'register your domain', 'domain listing', 'indexhelper', 'seo service', 'seo package',
        'rank your website', 'first page of google', 'page 1 of google', 'backlinks', 'guest post', 'web traffic',
        'website traffic', 'visible in online search', 'search visibility', 'domain registration', 'website design services',
    ];

    /** Shown when a visitor sends too many enquiries. */
    public const TOO_MANY = 'You have sent several enquiries in a short time. Please wait a little and try again.';

    /** Shown for a blocked message when the admin chose "Show an error message". */
    public const BLOCKED = 'Sorry, your message could not be sent. Please remove any links and try again, or contact us by phone or email.';

    /**
     * @param  array<string, mixed>  $data  the enquiry fields, including the "website" trap
     * @param  int|null  $startedAt  unix time the form was shown
     * @return array{0: string, 1: string|null} [ok | silent | error, message]
     */
    public static function check(array $data, ?int $startedAt, string $ip): array
    {
        if (filled($data['website'] ?? null)) {
            return ['silent', null];
        }

        $config = Plugin::active('spam-guard');

        // Per-visitor limit (the old fixed limit when the plugin is off).
        $limit = $config ? max(1, (int) ($config['max_per_hour'] ?: 5)) : 5;
        $decay = $config ? 3600 : 60;
        $key = 'enquiry:'.$ip;
        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return ['error', self::TOO_MANY];
        }

        if (! $config) {
            RateLimiter::hit($key, $decay);

            return ['ok', null];
        }

        $blocked = static::reason($data, $startedAt, $config);
        RateLimiter::hit($key, $decay);

        if ($blocked === null) {
            return ['ok', null];
        }

        logger()->info('Enquiry blocked by Spam Protection: '.$blocked, ['ip' => $ip, 'email' => $data['email'] ?? null]);

        return ($config['silent'] ?? 'on') === 'on' ? ['silent', null] : ['error', self::BLOCKED];
    }

    /**
     * Why the enquiry looks like spam, or null when it looks fine.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $config
     */
    public static function reason(array $data, ?int $startedAt, array $config): ?string
    {
        $minSeconds = (int) ($config['min_seconds'] ?? 3);
        if ($minSeconds > 0 && $startedAt && (time() - $startedAt) < $minSeconds) {
            return 'sent too fast';
        }

        $text = Str::lower(implode(' ', array_map('strval', array_filter([
            $data['name'] ?? '', $data['company'] ?? '', $data['message'] ?? '',
        ]))));

        // Links count with or without http(s)://, so "example.pro" counts too.
        $maxLinks = (int) ($config['max_links'] ?? 2);
        $links = preg_match_all('~(https?://|www\.|\[url|\b[a-z0-9-]{2,}\.(?:com|net|org|pro|info|biz|io|co|xyz|online|site|top|shop|store|click|link|live|ru|cn)\b)~i', $text);
        if ($links > $maxLinks) {
            return 'too many links';
        }

        if (($config['seo_spam'] ?? 'on') === 'on') {
            foreach (self::SEO_SPAM as $phrase) {
                if (Str::contains($text, $phrase)) {
                    return 'SEO or domain sales spam ("'.$phrase.'")';
                }
            }
        }

        foreach (static::lines($config['blocked_words'] ?? '') as $word) {
            if (Str::contains($text, Str::lower($word))) {
                return 'blocked word "'.$word.'"';
            }
        }

        $email = Str::lower((string) ($data['email'] ?? ''));
        foreach (static::lines($config['blocked_emails'] ?? '') as $blockedEmail) {
            $blockedEmail = Str::lower(ltrim($blockedEmail, '@'));
            if ($email === $blockedEmail || Str::endsWith($email, '@'.$blockedEmail) || Str::endsWith($email, '.'.$blockedEmail)) {
                return 'blocked email';
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    protected static function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R|,/', $value) ?: [])));
    }
}
