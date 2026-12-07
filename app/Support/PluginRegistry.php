<?php

namespace App\Support;

use App\Models\Plugin;

/**
 * Every plugin the website supports.
 *
 * Admins switch plugins on and off and fill in their settings from
 * Admin → Plugins. To add a new plugin: add an entry here, create the
 * Blade view(s) named in "slots" under resources/views/plugins, then run
 * `php artisan db:seed --class=SiteSeeder` (or just toggle it on in admin).
 *
 * Slots decide where a plugin is printed on the public site:
 *   head      – inside <head>
 *   top       – first thing inside <body>
 *   translate – the language picker area in the top bar
 *   bottom    – end of <body>
 *   footer    – just above the footer
 *   contact   – on the Contact page, under the offices
 *   certifications – on the About page and (if chosen) the Home page
 *
 * Field types: text, textarea, select (with "options"), list (with "columns"; saved as JSON).
 */
class PluginRegistry
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return static::builtIn() + static::custom();
    }

    /**
     * Plugins the admin created in Admin → Plugins → Create a plugin.
     * Each one prints its own code in the part of the page the admin chose.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function custom(): array
    {
        return Plugin::loaded()
            ->filter(fn (Plugin $plugin) => str_starts_with($plugin->key, 'custom-'))
            ->mapWithKeys(fn (Plugin $plugin) => [$plugin->key => static::customDefinition($plugin->config ?? [])])
            ->all();
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    public static function customDefinition(array $config = []): array
    {
        $location = in_array($config['location'] ?? '', array_keys(self::LOCATIONS), true) ? $config['location'] : 'bottom';

        return [
            'name' => filled($config['name'] ?? null) ? $config['name'] : 'My plugin',
            'description' => filled($config['description'] ?? null) ? $config['description'] : 'A plugin you created.',
            'icon' => 'code',
            'category' => 'Made by you',
            'enabled' => false,
            'custom' => true,
            'slots' => [$location => 'plugins.custom-plugin'],
            'fields' => [
                'name' => ['label' => 'Plugin name', 'type' => 'text', 'default' => ''],
                'description' => ['label' => 'Short description (only you see this)', 'type' => 'text', 'default' => ''],
                'location' => ['label' => 'Where on the page', 'type' => 'select', 'options' => self::LOCATIONS, 'default' => 'bottom'],
                'code' => ['label' => 'Code (HTML, CSS or JavaScript)', 'type' => 'textarea', 'default' => ''],
            ],
        ];
    }

    /**
     * Settings a plugin cannot work without. A list means "at least one of these".
     */
    public const NEEDS = [
        'whatsapp-chat' => ['phone'],
        'call-button' => ['phone'],
        'announcement-bar' => ['text'],
        'google-analytics' => ['measurement_id'],
        'live-chat' => ['property_id'],
        'enquiry-notifications' => ['notify_email'],
        'whatsapp-alerts' => ['phone', 'api_key'],
        'metal-prices' => ['api_key', 'manual_prices'],
        'newsletter' => ['action_url'],
        'tidio' => ['public_key'],
        'crisp-chat' => ['website_id'],
        'calendly' => ['url'],
        'meta-pixel' => ['pixel_id'],
        'linkedin-insight' => ['partner_id'],
        'google-tag-manager' => ['container_id'],
        'microsoft-clarity' => ['project_id'],
        'hotjar' => ['site_id'],
        'cloudflare-analytics' => ['token'],
        'plausible' => ['domain'],
        'search-verification' => ['google', 'bing', 'yandex', 'pinterest'],
        'custom-code' => ['head_code', 'footer_code'],
        'certifications' => ['items'],
        'google-adsense' => ['publisher_id'],
        'banner-ads' => ['banners'],
    ];

    /** Plugins that need every setting in NEEDS (the rest need just one). */
    private const NEEDS_ALL = ['whatsapp-alerts'];

    /**
     * Where a switched-on plugin can be seen, so nobody thinks it is broken.
     */
    public const WHERE = [
        'whatsapp-chat' => 'Green button, bottom corner of every page',
        'google-translate' => 'Language picker in the yellow top bar',
        'cookie-consent' => 'Banner at the bottom until the visitor clicks Accept (once per visitor)',
        'back-to-top' => 'Round button, bottom corner, after scrolling down the page',
        'announcement-bar' => 'Yellow strip at the very top of every page',
        'seo-meta' => 'Hidden: improves Google and link previews',
        'google-analytics' => 'Hidden: counts visitors in Google Analytics',
        'live-chat' => 'Chat bubble, bottom corner',
        'enquiry-notifications' => 'Works behind the scenes when an enquiry arrives',
        'whatsapp-alerts' => 'Works behind the scenes when an enquiry arrives',
        'metal-prices' => 'Black price strip at the very top of every page',
        'welcome-popup' => 'Popup after a few seconds, once per visitor',
        'share-buttons' => 'Share icons on the side of the page (computers only)',
        'call-button' => 'Call button, bottom corner (phones and tablets only)',
        'office-maps' => 'Office maps on the Contact page',
        'newsletter' => 'Sign-up box just above the footer of every page; sign-ups in Admin → Subscribers',
        'tidio' => 'Chat bubble, bottom corner',
        'crisp-chat' => 'Chat bubble, bottom corner',
        'calendly' => 'Book a meeting button, bottom corner',
        'business-schema' => 'Hidden: tells Google your company details',
        'custom-code' => 'Your code, added to every page',
        'coming-soon' => 'Visitors see a Coming soon page (you still see the site while logged in)',
        'spam-guard' => 'Works behind the scenes on the enquiry form',
        'certifications' => 'Certifications section on the About page (and the home page if you choose)',
        'quote-buttons' => '"Request a quote" on product cards, and a quote bar on product pages (phones)',
        'image-optimizer' => 'Works behind the scenes when you upload photos in the admin',
        'activity-log' => 'Admin → Activity log (Administrators only)',
        'google-adsense' => 'Ad spaces on the home page (between sections), under news stories, beside product details and above the footer. Your ads.txt is at /ads.txt',
        'banner-ads' => 'Your banners on the home page, under news stories, beside product details or above the footer (you choose for each banner)',
    ];

    /** Plugins that load an outside widget which a smooth page change would wipe out. */
    public const NEEDS_FULL_RELOAD = ['google-adsense', 'live-chat', 'tidio', 'crisp-chat', 'calendly', 'custom-code'];

    /**
     * The label of the first missing setting a plugin needs, or null when it has everything.
     *
     * @param  array<string, string>  $values
     */
    public static function missing(string $key, array $values): ?string
    {
        $needs = str_starts_with($key, 'custom-') ? ['code'] : (self::NEEDS[$key] ?? []);
        if ($key === 'newsletter' && ($values['provider'] ?? 'site') === 'site') {
            return null; // saved on the website: nothing to set up
        }
        if ($key === 'google-adsense' && ($values['mode'] ?? '') === 'test') {
            return null; // Test mode shows grey ad spaces without an AdSense account
        }
        if ($key === 'metal-prices' && ($values['source'] ?? '') === 'demo') {
            return null; // Test mode shows sample prices without a key
        }
        if ($needs === []) {
            return null;
        }

        $fields = static::get($key)['fields'] ?? [];
        $empty = array_values(array_filter($needs, fn (string $field) => in_array(trim((string) ($values[$field] ?? '')), ['', '[]'], true)));

        $ok = in_array($key, self::NEEDS_ALL, true) ? $empty === [] : count($empty) < count($needs);
        if ($ok) {
            return null;
        }

        $firstEmpty = $empty[0] ?? '';
        $label = $fields[$firstEmpty]['label'] ?? $firstEmpty;

        $label = trim(preg_replace('/\s*\(.*\)\s*/', ' ', $label));

        return preg_replace('/^your\s+/i', '', $label);
    }

    public static function where(string $key): string
    {
        if (str_starts_with($key, 'custom-')) {
            $location = static::get($key)['slots'] ?? [];

            return 'Your code, added to every page ('.(array_key_first($location) ?? 'bottom').' of the page)';
        }

        return self::WHERE[$key] ?? 'On every page of the website';
    }

    /**
     * True when a switched-on plugin needs normal page loads to keep working.
     */
    public static function needsFullReload(): bool
    {
        foreach (static::all() as $key => $definition) {
            if ((in_array($key, self::NEEDS_FULL_RELOAD, true) || str_starts_with($key, 'custom-'))
                && ($values = Plugin::active($key)) !== null
                && static::missing($key, $values) === null) {
                return true;
            }
        }

        return false;
    }

    public const LOCATIONS = [
        'head' => 'Inside <head> (tracking codes, verification tags, CSS)',
        'top' => 'Top of the page (banners, notices)',
        'bottom' => 'Bottom of the page (chat widgets, scripts)',
    ];

    /**
     * Plugins that come with the website.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function builtIn(): array
    {
        return [
            'whatsapp-chat' => [
                'category' => 'Chat & contact',
                'name' => 'WhatsApp Chat Button',
                'description' => 'A floating WhatsApp button so visitors can message you instantly from any page.',
                'icon' => 'chat-bubble-left-right',
                'enabled' => true,
                'slots' => ['bottom' => 'plugins.whatsapp-chat'],
                'fields' => [
                    'phone' => ['label' => 'WhatsApp number (with country code)', 'type' => 'text', 'default' => '+2347041639408'],
                    'message' => ['label' => 'Pre-filled message', 'type' => 'text', 'default' => 'Hello ZazaOGB, I would like to make an enquiry.'],
                    'label' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Chat with us'],
                    'position' => ['label' => 'Position', 'type' => 'select', 'options' => ['right' => 'Bottom right', 'left' => 'Bottom left'], 'default' => 'right'],
                ],
            ],

            'google-translate' => [
                'category' => 'Site tools',
                'name' => 'Google Translate',
                'description' => 'Language picker in the menu so international buyers can read the site in their own language.',
                'icon' => 'language',
                'enabled' => true,
                'slots' => ['translate' => 'plugins.google-translate', 'bottom' => 'plugins.google-translate-engine'],
                'fields' => [
                    'languages' => ['label' => 'Language codes (comma separated)', 'type' => 'text', 'default' => 'en,fr,ar,zh-CN,es,pt,de,hi,ha,yo,ig'],
                ],
            ],

            'cookie-consent' => [
                'category' => 'Site tools',
                'name' => 'Cookie Consent Banner',
                'description' => 'A small banner asking visitors to accept cookies. Remembers their choice.',
                'icon' => 'shield-check',
                'enabled' => true,
                'slots' => ['bottom' => 'plugins.cookie-consent'],
                'fields' => [
                    'message' => ['label' => 'Banner message', 'type' => 'textarea', 'default' => 'We use cookies to improve your experience on our website. By continuing to browse, you agree to our use of cookies.'],
                    'button' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Accept'],
                ],
            ],

            'back-to-top' => [
                'category' => 'Site tools',
                'name' => 'Back to Top Button',
                'description' => 'Shows an arrow button that scrolls the page back to the top.',
                'icon' => 'arrow-up-circle',
                'enabled' => true,
                'slots' => ['bottom' => 'plugins.back-to-top'],
                'fields' => [],
            ],

            'announcement-bar' => [
                'category' => 'Engagement',
                'name' => 'Announcement Bar',
                'description' => 'A gold strip at the very top of the site for news, offers or notices.',
                'icon' => 'megaphone',
                'enabled' => false,
                'slots' => ['top' => 'plugins.announcement-bar'],
                'fields' => [
                    'text' => ['label' => 'Announcement text', 'type' => 'text', 'default' => 'Now accepting enquiries for copper cathode and titanium-bearing minerals.'],
                    'link' => ['label' => 'Link URL (optional)', 'type' => 'text', 'default' => ''],
                    'link_text' => ['label' => 'Link text', 'type' => 'text', 'default' => 'Enquire now'],
                ],
            ],

            'seo-meta' => [
                'category' => 'SEO',
                'name' => 'SEO & Social Sharing',
                'description' => 'The title and description Google shows for each page, keywords, and the preview (title, text and picture) shown when your link is shared on WhatsApp, Facebook or LinkedIn. Products and news use their own name, summary and photo automatically.',
                'icon' => 'magnifying-glass',
                'enabled' => true,
                'slots' => ['head' => 'plugins.seo-meta'],
                'fields' => [
                    'meta_description' => ['label' => 'Site description', 'type' => 'textarea', 'default' => 'ZazaOGB Metals and Minerals connects verified producers and suppliers with qualified buyers for gold, copper cathode, Millberry copper wire scrap, aluminum ingots, titanium, lithium, magnesium and manganese.'],
                    'keywords' => ['label' => 'Keywords (comma separated)', 'type' => 'text', 'default' => 'metals, minerals, gold, copper cathode, millberry copper, aluminum ingot, titanium, lithium, magnesium, manganese, Nigeria, USA'],
                    'share_image' => ['label' => 'Share image URL', 'type' => 'text', 'default' => '/images/zazaogb-logo.jpg'],
                    'title_home' => ['label' => 'Home page: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_home' => ['label' => 'Home page: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_about' => ['label' => 'About: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_about' => ['label' => 'About: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_values' => ['label' => 'Our Values: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_values' => ['label' => 'Our Values: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_products' => ['label' => 'Products: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_products' => ['label' => 'Products: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_gallery' => ['label' => 'Gallery: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_gallery' => ['label' => 'Gallery: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_news' => ['label' => 'News: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_news' => ['label' => 'News: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_contact' => ['label' => 'Contact: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_contact' => ['label' => 'Contact: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                    'title_foundation' => ['label' => 'Foundation: Google title (optional)', 'type' => 'text', 'default' => ''],
                    'desc_foundation' => ['label' => 'Foundation: Google description (optional)', 'type' => 'textarea', 'default' => ''],
                ],
            ],

            'google-analytics' => [
                'category' => 'Analytics',
                'name' => 'Google Analytics',
                'description' => 'Track visitors with Google Analytics 4.',
                'icon' => 'chart-bar',
                'enabled' => false,
                'slots' => ['head' => 'plugins.google-analytics'],
                'fields' => [
                    'measurement_id' => ['label' => 'Measurement ID (G-XXXXXXX)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'live-chat' => [
                'category' => 'Chat & contact',
                'name' => 'Live Chat (Tawk.to)',
                'description' => 'Free live chat widget from tawk.to. Paste your Property ID and Widget ID from the tawk.to dashboard.',
                'icon' => 'chat-bubble-oval-left-ellipsis',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.live-chat'],
                'fields' => [
                    'property_id' => ['label' => 'Property ID', 'type' => 'text', 'default' => ''],
                    'widget_id' => ['label' => 'Widget ID', 'type' => 'text', 'default' => 'default'],
                ],
            ],

            'enquiry-notifications' => [
                'category' => 'Chat & contact',
                'name' => 'Enquiry Emails',
                'description' => 'Emails you (and, if you choose, your whole team) each new enquiry, and sends the visitor an automatic thank-you email with a copy of what they sent. Needs email (MAIL_*) set up in your .env file.',
                'icon' => 'envelope',
                'enabled' => false,
                'slots' => [],
                'test' => true,
                'fields' => [
                    'notify_email' => ['label' => 'Send enquiry alerts to (your email)', 'type' => 'text', 'default' => ''],
                    'team_alerts' => ['label' => 'Also alert your team', 'type' => 'select', 'options' => ['off' => 'No, only the email above', 'admins' => 'Yes: every Administrator', 'enquiries' => 'Yes: every Administrator and Enquiries officer'], 'default' => 'off'],
                    'customer_reply' => ['label' => 'Thank-you email to the visitor', 'type' => 'select', 'options' => ['on' => 'On: send it automatically', 'off' => 'Off'], 'default' => 'on'],
                    'reply_subject' => ['label' => 'Thank-you email subject', 'type' => 'text', 'default' => 'We received your enquiry | ZazaOGB Metals and Minerals'],
                    'reply_message' => ['label' => 'Thank-you email message (blank line between paragraphs)', 'type' => 'textarea', 'default' => "Thank you for contacting ZazaOGB Metals and Minerals. Our team will review your requirements and reply with next steps, usually within one business day.\n\nTo speed things up, you can include the specification, quantity, delivery destination and preferred payment terms in your reply."],
                ],
            ],

            'whatsapp-alerts' => [
                'category' => 'Chat & contact',
                'name' => 'WhatsApp Enquiry Alerts',
                'description' => 'Sends a WhatsApp message to your own phone the moment a new enquiry arrives. Free, using CallMeBot.',
                'icon' => 'chat',
                'enabled' => false,
                'slots' => [],
                'test' => true,
                'fields' => [
                    'phone' => ['label' => 'Your WhatsApp number (with country code, e.g. +2347041639408)', 'type' => 'text', 'default' => ''],
                    'api_key' => ['label' => 'CallMeBot API key', 'type' => 'text', 'default' => ''],
                ],
            ],

            'spam-guard' => [
                'category' => 'Security',
                'name' => 'Spam Protection',
                'description' => 'Stops bots and junk enquiries: a hidden trap field, a speed check, a limit per visitor, and filters for links, words and email addresses you choose.',
                'icon' => 'lock',
                'enabled' => true,
                'slots' => [],
                'fields' => [
                    'max_per_hour' => ['label' => 'Most enquiries one visitor can send per hour', 'type' => 'text', 'default' => '5'],
                    'min_seconds' => ['label' => 'Block forms sent faster than this many seconds (bots fill forms instantly)', 'type' => 'text', 'default' => '3'],
                    'max_links' => ['label' => 'Most web links allowed in one message (example.com counts as a link too)', 'type' => 'text', 'default' => '2'],
                    'seo_spam' => ['label' => 'Block "get on Google", SEO and domain sales spam', 'type' => 'select', 'options' => ['on' => 'Yes, block it', 'off' => 'No'], 'default' => 'on'],
                    'blocked_words' => ['label' => 'Blocked words or phrases (one per line)', 'type' => 'textarea', 'default' => "casino\nviagra\nseo services\nbacklinks\nloan offer\nbinary option"],
                    'blocked_emails' => ['label' => 'Blocked email addresses or domains (one per line, e.g. spam-domain.com)', 'type' => 'textarea', 'default' => ''],
                    'silent' => ['label' => 'When a message is blocked', 'type' => 'select', 'options' => ['on' => 'Show "Thank you" anyway, so bots don\'t learn (recommended)', 'off' => 'Show an error message'], 'default' => 'on'],
                ],
            ],

            'certifications' => [
                'category' => 'Engagement',
                'name' => 'Certifications & Licences',
                'description' => 'A trust section listing your mining licence, export permits, registrations and assay reports, each with an optional certificate file buyers can open.',
                'icon' => 'shield-check',
                'enabled' => false,
                'slots' => ['certifications' => 'plugins.certifications'],
                'fields' => [
                    'kicker' => ['label' => 'Small label', 'type' => 'text', 'default' => 'Compliance'],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Licences & certifications'],
                    'intro' => ['label' => 'Short text under the heading', 'type' => 'textarea', 'default' => 'We operate with the registrations and permits required to source and export metals and minerals. Copies are available to verified buyers on request.'],
                    'show_on' => ['label' => 'Show on', 'type' => 'select', 'options' => ['about' => 'About page', 'home' => 'Home page', 'both' => 'About and Home pages'], 'default' => 'about'],
                    'items' => ['label' => 'Certificates', 'type' => 'list', 'add' => 'Add a certificate', 'columns' => [
                        'title' => ['Name (e.g. Mining Lease)', 'input'],
                        'issuer' => ['Issued by', 'short'],
                        'number' => ['Number / reference (optional)', 'input'],
                        'year' => ['Year or valid until', 'short'],
                        'file' => ['Certificate file or photo (optional)', 'upload'],
                    ], 'default' => ''],
                ],
            ],

            'quote-buttons' => [
                'category' => 'Engagement',
                'name' => 'Request a Quote Buttons',
                'description' => 'Adds a "Request a quote" button to every product card, and a quote bar fixed to the bottom of product pages on phones. The enquiry form opens with that product already chosen.',
                'icon' => 'document',
                'enabled' => true,
                'slots' => ['bottom' => 'plugins.quote-bar'],
                'fields' => [
                    'button' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Request a quote'],
                    'mobile_bar' => ['label' => 'Quote bar on product pages (phones)', 'type' => 'select', 'options' => ['on' => 'On', 'off' => 'Off'], 'default' => 'on'],
                ],
            ],

            'image-optimizer' => [
                'category' => 'Site tools',
                'name' => 'Image Compression (WebP)',
                'description' => 'Shrinks photos you upload for products, news and the gallery, and saves them as WebP, so pages load much faster. Photos already uploaded are not changed.',
                'icon' => 'photo',
                'enabled' => true,
                'slots' => [],
                'fields' => [
                    'max_width' => ['label' => 'Largest width in pixels (bigger photos are resized)', 'type' => 'text', 'default' => '2000'],
                    'quality' => ['label' => 'Quality (60 = smallest files, 90 = best quality)', 'type' => 'text', 'default' => '80'],
                    'format' => ['label' => 'Save as', 'type' => 'select', 'options' => ['webp' => 'WebP (smallest, recommended)', 'original' => 'Keep JPG / PNG, only resize'], 'default' => 'webp'],
                ],
            ],

            'activity-log' => [
                'category' => 'Security',
                'name' => 'Activity Log',
                'description' => 'Records who signed in and who added, changed, deleted or restored products, news, gallery photos, enquiries, plugins, settings and team members.',
                'icon' => 'clock',
                'enabled' => true,
                'slots' => [],
                'link' => 'admin.activity.index',
                'fields' => [
                    'keep_days' => ['label' => 'Keep records for (days)', 'type' => 'text', 'default' => '180'],
                ],
            ],

            /* ------------------------------------------------------------------
             | Advertising
             * ------------------------------------------------------------------ */

            'google-adsense' => [
                'category' => 'Advertising',
                'name' => 'Google AdSense',
                'description' => 'Earn money from Google ads. Paste your AdSense publisher ID and choose auto ads, or add an ad unit ID for each ad space. Your ads.txt file is created for you at /ads.txt. Test mode shows grey boxes where the ads will go, without an AdSense account.',
                'icon' => 'banknote',
                'enabled' => false,
                'slots' => [
                    'head' => 'plugins.google-adsense',
                    'ad-home' => 'plugins.google-adsense',
                    'ad-article' => 'plugins.google-adsense',
                    'ad-product' => 'plugins.google-adsense',
                    'ad-footer' => 'plugins.google-adsense',
                ],
                'fields' => [
                    'mode' => ['label' => 'How ads are shown', 'type' => 'select', 'options' => ['auto' => 'Auto ads: Google picks the best places (turn on Auto ads in AdSense too)', 'units' => 'Only in my ad spaces below (uses the ad unit IDs)', 'both' => 'Auto ads and my ad spaces', 'test' => 'Test mode: grey boxes show where ads will go (no real ads)'], 'default' => 'test'],
                    'publisher_id' => ['label' => 'AdSense publisher ID (looks like ca-pub-1234567890123456: AdSense → Account → Account information)', 'type' => 'text', 'default' => ''],
                    'slot_home' => ['label' => 'Ad unit ID for the home page space (numbers only, e.g. 1234567890; leave empty for no ad there)', 'type' => 'text', 'default' => ''],
                    'slot_article' => ['label' => 'Ad unit ID under news stories', 'type' => 'text', 'default' => ''],
                    'slot_product' => ['label' => 'Ad unit ID beside product details', 'type' => 'text', 'default' => ''],
                    'slot_footer' => ['label' => 'Ad unit ID above the footer (every page)', 'type' => 'text', 'default' => ''],
                    'consent' => ['label' => 'When to load ads', 'type' => 'select', 'options' => ['always' => 'Straight away', 'after' => 'Only after the visitor clicks Accept on the cookie banner'], 'default' => 'always'],
                    'label' => ['label' => 'Small label above each ad space', 'type' => 'text', 'default' => 'Advertisement'],
                    'ads_txt_extra' => ['label' => 'Extra lines for ads.txt (optional, one per line, for other ad networks)', 'type' => 'textarea', 'default' => ''],
                ],
            ],

            'banner-ads' => [
                'category' => 'Advertising',
                'name' => 'Banner Ads',
                'description' => 'Sell or show your own banner adverts: upload a picture, add a link, pick where it shows and (optionally) the dates it runs. When several banners share a place, a different one shows each time a page opens.',
                'icon' => 'megaphone',
                'enabled' => false,
                'slots' => [
                    'ad-home' => 'plugins.banner-ads',
                    'ad-article' => 'plugins.banner-ads',
                    'ad-product' => 'plugins.banner-ads',
                    'ad-footer' => 'plugins.banner-ads',
                ],
                'fields' => [
                    'label' => ['label' => 'Small label above each banner (empty for none)', 'type' => 'text', 'default' => 'Sponsored'],
                    'new_tab' => ['label' => 'Open banner links', 'type' => 'select', 'options' => ['on' => 'In a new tab', 'off' => 'In the same tab'], 'default' => 'on'],
                    'banners' => ['label' => 'Banners (best sizes: 1200 x 200 for wide places, 600 x 500 beside product details)', 'type' => 'list', 'add' => 'Add a banner', 'columns' => [
                        'title' => ['Name (advertiser or campaign, also read out to blind visitors)', 'input'],
                        'placement' => ['Show it', 'select', [
                            'footer' => 'Above the footer, every page',
                            'home' => 'Home page, between sections',
                            'article' => 'Under news stories',
                            'product' => 'Beside product details',
                        ]],
                        'image' => ['Banner picture', 'upload'],
                        'starts' => ['Start date (optional)', 'date'],
                        'ends' => ['End date (optional)', 'date'],
                        'link' => ['Link when clicked (optional, e.g. https://advertiser.com)', 'input'],
                    ], 'default' => ''],
                ],
            ],

            /* ------------------------------------------------------------------
             | Plugin library: switch on and fill in an ID, no code needed.
             * ------------------------------------------------------------------ */

            'metal-prices' => [
                'name' => 'Live Metal Prices (LME)',
                'category' => 'Engagement',
                'description' => 'A moving strip of metal prices at the top of every page, in your own colours: copper, aluminium, zinc, nickel and lead from the London Metal Exchange (LME), plus gold, silver and platinum. Prices come automatically from Metals.dev (free API key), or you can type them in yourself.',
                'icon' => 'chart',
                'enabled' => false,
                'slots' => ['ticker' => 'plugins.metal-prices'],
                'fields' => [
                    'source' => ['label' => 'Where the prices come from', 'type' => 'select', 'options' => ['api' => 'Automatic, from Metals.dev (LME prices, free API key)', 'manual' => 'I will type the prices in myself (below)', 'demo' => 'Test mode: sample prices to preview the design (not real prices)'], 'default' => 'api'],
                    'api_key' => ['label' => 'Metals.dev API key (free: sign up at metals.dev, then copy the key from your dashboard)', 'type' => 'text', 'default' => ''],
                    'show' => ['label' => 'Metals to show', 'type' => 'select', 'options' => ['all' => 'LME copper, aluminium, zinc, nickel, lead + gold, silver, platinum', 'lme' => 'LME base metals only'], 'default' => 'all'],
                    'refresh_hours' => ['label' => 'Update the prices every ... hours (the free Metals.dev plan allows 100 updates a month, so keep this at 8 or more)', 'type' => 'text', 'default' => '8'],
                    'label' => ['label' => 'Gold label at the start of the strip', 'type' => 'text', 'default' => 'LME'],
                    'style' => ['label' => 'Look', 'type' => 'select', 'options' => ['dark' => 'Black strip with a gold label', 'light' => 'White strip with a gold label'], 'default' => 'dark'],
                    'manual_prices' => ['label' => 'Prices typed in by you (only used when "I will type the prices in myself" is chosen)', 'type' => 'list', 'add' => 'Add a metal', 'columns' => [
                        'name' => ['Metal (e.g. Copper)', 'input'],
                        'price' => ['Price in US$ (e.g. 9850)', 'short'],
                        'unit' => ['Per (e.g. t or oz)', 'short'],
                        'change' => ['Change % (optional, e.g. 0.8 or -1.2)', 'short'],
                    ], 'default' => ''],
                ],
            ],

            'welcome-popup' => [
                'name' => 'Welcome Popup',
                'category' => 'Engagement',
                'description' => 'A popup shown once to each visitor after a few seconds, for an offer, announcement or call to action.',
                'icon' => 'megaphone',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.welcome-popup'],
                'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Looking for a reliable supplier?'],
                    'message' => ['label' => 'Message', 'type' => 'textarea', 'default' => 'Tell us the product, quantity and destination, and our team will get back to you with next steps.'],
                    'button' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Submit an enquiry'],
                    'link' => ['label' => 'Button link', 'type' => 'text', 'default' => '/contact#enquiry'],
                    'delay' => ['label' => 'Show after (seconds)', 'type' => 'text', 'default' => '8'],
                ],
            ],

            'share-buttons' => [
                'name' => 'Social Share Buttons',
                'category' => 'Engagement',
                'description' => 'A small floating bar so visitors can share any page on WhatsApp, LinkedIn, Facebook, X or by email.',
                'icon' => 'users',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.share-buttons'],
                'fields' => [
                    'position' => ['label' => 'Position', 'type' => 'select', 'options' => ['left' => 'Left side', 'right' => 'Right side'], 'default' => 'left'],
                ],
            ],

            'call-button' => [
                'name' => 'Click-to-Call Button',
                'category' => 'Chat & contact',
                'description' => 'A floating phone button on mobile phones so visitors can call you with one tap.',
                'icon' => 'phone',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.call-button'],
                'fields' => [
                    'phone' => ['label' => 'Phone number (with country code)', 'type' => 'text', 'default' => '+2347041639408'],
                    'position' => ['label' => 'Position', 'type' => 'select', 'options' => ['left' => 'Bottom left', 'right' => 'Bottom right'], 'default' => 'left'],
                ],
            ],

            'office-maps' => [
                'name' => 'Office Maps (Google Maps)',
                'category' => 'Chat & contact',
                'description' => 'Shows a Google map for each office on the Contact page. Type the address and ZIP / postcode Google should find for each office, or leave them empty to use the addresses in Company & Theme.',
                'icon' => 'map-pin',
                'enabled' => false,
                'slots' => ['contact' => 'plugins.office-maps'],
                'fields' => [
                    'ng_address' => ['label' => 'Nigeria office: address for the map (leave empty to use the Company address)', 'type' => 'text', 'default' => ''],
                    'ng_zip' => ['label' => 'Nigeria office: postcode (optional)', 'type' => 'text', 'default' => ''],
                    'us_address' => ['label' => 'USA office: address for the map (leave empty to use the Company address)', 'type' => 'text', 'default' => ''],
                    'us_zip' => ['label' => 'USA office: ZIP code (optional)', 'type' => 'text', 'default' => ''],
                    'zoom' => ['label' => 'Map zoom (1 = world, 18 = street)', 'type' => 'text', 'default' => '14'],
                ],
            ],

            'newsletter' => [
                'name' => 'Newsletter Signup',
                'category' => 'Marketing',
                'description' => 'An email sign-up box above the footer of every page. Sign-ups are saved in Admin → Subscribers (download them to Excel any time), or sent to your Mailchimp list if you prefer.',
                'icon' => 'mail',
                'enabled' => false,
                'slots' => ['footer' => 'plugins.newsletter'],
                'link' => 'admin.subscribers.index',
                'fields' => [
                    'provider' => ['label' => 'Where sign-ups go', 'type' => 'select', 'options' => ['site' => 'Save them on this website (Admin → Subscribers)', 'mailchimp' => 'Send them to my Mailchimp list'], 'default' => 'site'],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Market updates in your inbox'],
                    'text' => ['label' => 'Text', 'type' => 'text', 'default' => 'Occasional news on metals, minerals and supply opportunities. No spam.'],
                    'button' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Subscribe'],
                    'success' => ['label' => 'Message after signing up', 'type' => 'text', 'default' => 'Thank you! You are now subscribed.'],
                    'welcome' => ['label' => 'Welcome email to new subscribers', 'type' => 'select', 'options' => ['on' => 'Send a welcome email (with an unsubscribe link)', 'off' => 'Don\'t send an email'], 'default' => 'on'],
                    'action_url' => ['label' => 'Mailchimp form action URL (only for "Send them to my Mailchimp list": Mailchimp → Audience → Signup forms → Embedded forms)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'tidio' => [
                'name' => 'Tidio Live Chat',
                'category' => 'Chat & contact',
                'description' => 'Free live chat and chatbot from tidio.com. Paste your public key from Tidio → Settings → Developer.',
                'icon' => 'chat',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.tidio'],
                'fields' => [
                    'public_key' => ['label' => 'Tidio public key', 'type' => 'text', 'default' => ''],
                ],
            ],

            'crisp-chat' => [
                'name' => 'Crisp Live Chat',
                'category' => 'Chat & contact',
                'description' => 'Live chat from crisp.chat. Paste your Website ID from Crisp → Settings → Website settings → Setup instructions.',
                'icon' => 'chat',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.crisp-chat'],
                'fields' => [
                    'website_id' => ['label' => 'Crisp Website ID', 'type' => 'text', 'default' => ''],
                ],
            ],

            'calendly' => [
                'name' => 'Calendly Meeting Booking',
                'category' => 'Chat & contact',
                'description' => 'A floating "Book a meeting" button that opens your Calendly booking page in a popup.',
                'icon' => 'clock',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.calendly'],
                'fields' => [
                    'url' => ['label' => 'Your Calendly link (e.g. https://calendly.com/yourname/30min)', 'type' => 'text', 'default' => ''],
                    'text' => ['label' => 'Button text', 'type' => 'text', 'default' => 'Book a meeting'],
                ],
            ],

            'meta-pixel' => [
                'name' => 'Meta (Facebook & Instagram) Pixel',
                'category' => 'Marketing',
                'description' => 'Measure and target your Facebook and Instagram ads. Paste your Pixel ID from Meta Events Manager.',
                'icon' => 'bolt',
                'enabled' => false,
                'slots' => ['head' => 'plugins.meta-pixel'],
                'fields' => [
                    'pixel_id' => ['label' => 'Pixel ID (numbers only)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'linkedin-insight' => [
                'name' => 'LinkedIn Insight Tag',
                'category' => 'Marketing',
                'description' => 'Measure LinkedIn ads and see which companies visit your site. Paste your Partner ID from LinkedIn Campaign Manager.',
                'icon' => 'bolt',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.linkedin-insight'],
                'fields' => [
                    'partner_id' => ['label' => 'Partner ID (numbers only)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'google-tag-manager' => [
                'name' => 'Google Tag Manager',
                'category' => 'Marketing',
                'description' => 'Manage all your tracking and ad tags from one Google account. Paste your container ID (GTM-XXXXXXX).',
                'icon' => 'code',
                'enabled' => false,
                'slots' => ['head' => 'plugins.google-tag-manager', 'top' => 'plugins.google-tag-manager-body'],
                'fields' => [
                    'container_id' => ['label' => 'Container ID (GTM-XXXXXXX)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'microsoft-clarity' => [
                'name' => 'Microsoft Clarity',
                'category' => 'Analytics',
                'description' => 'Free heatmaps and session recordings that show how visitors use your site. Paste your project ID from clarity.microsoft.com.',
                'icon' => 'eye',
                'enabled' => false,
                'slots' => ['head' => 'plugins.microsoft-clarity'],
                'fields' => [
                    'project_id' => ['label' => 'Clarity project ID', 'type' => 'text', 'default' => ''],
                ],
            ],

            'hotjar' => [
                'name' => 'Hotjar',
                'category' => 'Analytics',
                'description' => 'Heatmaps, recordings and feedback polls. Paste your Site ID (numbers) from Hotjar.',
                'icon' => 'eye',
                'enabled' => false,
                'slots' => ['head' => 'plugins.hotjar'],
                'fields' => [
                    'site_id' => ['label' => 'Hotjar Site ID (numbers only)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'cloudflare-analytics' => [
                'name' => 'Cloudflare Web Analytics',
                'category' => 'Analytics',
                'description' => 'Free, privacy-friendly visitor statistics. Paste the token from Cloudflare → Web Analytics.',
                'icon' => 'chart',
                'enabled' => false,
                'slots' => ['bottom' => 'plugins.cloudflare-analytics'],
                'fields' => [
                    'token' => ['label' => 'Beacon token', 'type' => 'text', 'default' => ''],
                ],
            ],

            'plausible' => [
                'name' => 'Plausible Analytics',
                'category' => 'Analytics',
                'description' => 'Simple, cookie-free visitor statistics from plausible.io (paid service).',
                'icon' => 'chart',
                'enabled' => false,
                'slots' => ['head' => 'plugins.plausible'],
                'fields' => [
                    'domain' => ['label' => 'Your domain as set in Plausible (e.g. zazaogb.com)', 'type' => 'text', 'default' => ''],
                ],
            ],

            'search-verification' => [
                'name' => 'Search Engine Verification',
                'category' => 'SEO',
                'description' => 'Prove you own the site to Google Search Console, Bing, Yandex and Pinterest so you can see how you appear in search.',
                'icon' => 'search',
                'enabled' => false,
                'slots' => ['head' => 'plugins.search-verification'],
                'fields' => [
                    'google' => ['label' => 'Google Search Console code (content="..." value only)', 'type' => 'text', 'default' => ''],
                    'bing' => ['label' => 'Bing Webmaster code', 'type' => 'text', 'default' => ''],
                    'yandex' => ['label' => 'Yandex code', 'type' => 'text', 'default' => ''],
                    'pinterest' => ['label' => 'Pinterest code', 'type' => 'text', 'default' => ''],
                ],
            ],

            'business-schema' => [
                'name' => 'Google Business Details (Schema)',
                'category' => 'SEO',
                'description' => 'Tells Google your company name, logo, phone numbers, addresses and social links, so search results can show them. Uses Company & Theme.',
                'icon' => 'star',
                'enabled' => false,
                'slots' => ['head' => 'plugins.business-schema'],
                'fields' => [],
            ],

            'custom-code' => [
                'category' => 'Site tools',
                'name' => 'Custom Header & Footer Code',
                'description' => 'Paste extra code (verification tags, pixels, chat widgets) into the site header or footer.',
                'icon' => 'code-bracket',
                'enabled' => false,
                'slots' => ['head' => 'plugins.custom-code-head', 'bottom' => 'plugins.custom-code-footer'],
                'fields' => [
                    'head_code' => ['label' => 'Code for <head>', 'type' => 'textarea', 'default' => ''],
                    'footer_code' => ['label' => 'Code before </body>', 'type' => 'textarea', 'default' => ''],
                ],
            ],

            'coming-soon' => [
                'category' => 'Site tools',
                'name' => 'Coming Soon / Maintenance Mode',
                'description' => 'Hide the public website behind a "coming soon" page. You stay able to see the site while logged in as admin.',
                'icon' => 'wrench-screwdriver',
                'enabled' => false,
                'slots' => [],
                'fields' => [
                    'heading' => ['label' => 'Heading', 'type' => 'text', 'default' => 'Our new website is coming soon'],
                    'message' => ['label' => 'Message', 'type' => 'textarea', 'default' => 'We are putting the finishing touches on our website. For enquiries, please call or WhatsApp us.'],
                ],
            ],
        ];
    }

    /**
     * Rows of a "list" field (e.g. the certificates), as arrays.
     *
     * @param  array<string, string>  $values
     * @return array<int, array<string, string>>
     */
    public static function rows(array $values, string $field): array
    {
        $rows = json_decode((string) ($values[$field] ?? ''), true);

        return is_array($rows) ? array_values(array_filter($rows, 'is_array')) : [];
    }

    /**
     * Tidy a list sent from the admin: known columns only, plain text, no empty rows.
     *
     * @param  array<string, array{0: string, 1: string, 2?: array<string, string>}>  $columns
     */
    public static function cleanRows(array $columns, ?string $json): string
    {
        $rows = json_decode((string) $json, true);
        $first = array_key_first($columns);
        $clean = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $item = [];
            foreach ($columns as $column => $options) {
                $value = mb_substr(trim(strip_tags((string) ($row[$column] ?? ''))), 0, 500);
                if ($options[1] === 'select') {
                    $choices = array_keys($options[2] ?? []);
                    $value = in_array($value, $choices, true) ? $value : (string) ($choices[0] ?? '');
                }
                if ($options[1] === 'date' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                    $value = '';
                }
                $item[$column] = $value;
            }
            if ($item[$first] !== '') {
                $clean[] = $item;
            }
        }

        return (string) json_encode(array_slice($clean, 0, 40), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, static::all());
    }

    /**
     * Default values for a plugin's settings.
     *
     * @return array<string, string>
     */
    public static function defaults(string $key): array
    {
        /** @var array<string, array<string, mixed>> $fields */
        $fields = static::get($key)['fields'] ?? [];

        return collect($fields)
            ->map(fn (array $field) => (string) ($field['default'] ?? ''))
            ->all();
    }
}
