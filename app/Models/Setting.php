<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Once;
use Illuminate\Support\Str;

/**
 * Simple key/value store for the company details shown on the website.
 *
 * @property string $key
 * @property string|null $value
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Default values. These show on the site until the admin changes them.
     */
    public const DEFAULTS = [
        'company_name' => 'ZazaOGB Metals and Minerals',
        'tagline' => 'Sourcing Today... Building Tomorrow',
        'theme' => 'gold',
        'hero_eyebrow' => 'Metals & Minerals Sourcing · Nigeria & USA',
        'hero_line_1' => 'Quality Minerals.',
        'hero_line_2' => 'Global Buyers.',
        'hero_line_3' => 'Built on Trust.',
        'hero_text' => 'ZazaOGB Metals and Minerals facilitates the sourcing and supply of quality metals and minerals, linking verified producers and suppliers with qualified industrial buyers and partners around the world.',
        'email' => '',
        'phone_ng' => '+234 704 163 9408',
        'phone_us' => '+1 (779) 306-3886',
        'address_ng' => '14 Fredrick Avenue, University View Estate, Lekki, Eti-Osa, Lagos State, Nigeria',
        'address_us' => '1940 Horseshoe Bend, Tobyhanna, PA 18456, United States of America',
        'about_intro' => 'A metals and minerals sourcing company with offices in Lagos, Nigeria and Pennsylvania, USA.',
        'about_text' => "ZazaOGB Metals and Minerals is a sourcing and trading company focused on precious metals, base metals and critical minerals. We work at the point where producers and industry meet, helping verified mines, refiners and recyclers reach qualified buyers, and helping buyers secure dependable supply.\n\nWith a presence in both Nigeria and the United States, we bridge African resources and global markets. Every opportunity goes through a careful review of the supplier, the material specification and the commercial terms before it moves forward.\n\nOur portfolio covers gold, copper cathode, Millberry copper wire scrap, aluminum ingots (A7 & A8), titanium, lithium, magnesium and manganese, supplied to manufacturers, refiners, traders and industrial partners.",
        'enquiry_intro' => 'Qualified buyers and authorised suppliers can submit their requirements below for a preliminary commercial review. Our team will respond with next steps.',
        'hero_mode' => 'video',
        'stat_1_value' => '',
        'stat_1_label' => 'Core metals & minerals',
        'stat_2_value' => '2',
        'stat_2_label' => 'Offices: Lagos & Pennsylvania',
        'stat_3_value' => '6-step',
        'stat_3_label' => 'Verified transaction process',
        'stat_4_value' => 'KYC / KYB',
        'stat_4_label' => 'On every counterparty',
        'trust_title' => 'How we protect every transaction',
        'trust_items' => "Independent inspection & assay\nKYC / KYB on every counterparty\nLOI · FCO · SPA contracts\nLC / SBLC payment instruments\nChain-of-custody documents\nOffices in Nigeria & the USA",
        'foundation_title' => 'Small Actions, Lasting Impact',
        'foundation_intro' => 'We believe responsible sourcing should leave the communities around it better off.',
        'foundation_text' => "Through our foundation work we aim to support the communities where the metals and minerals we trade come from.\n\nReplace this text in Admin → Company & Theme → Foundation with your own projects, partners and results.",
        'legal_line' => '',
        'values_items' => '[{"icon": "shield", "title": "Integrity", "text": "We are honest in every dealing and only put our name to transactions we believe in."}, {"icon": "eye", "title": "Transparency", "text": "Specifications, documents and terms are shared clearly, so every party knows where it stands."}, {"icon": "document", "title": "Compliance", "text": "We respect the laws, regulations and due diligence standards of every market we work in."}, {"icon": "users", "title": "Partnership", "text": "We build long-term relationships with producers, suppliers and buyers based on mutual benefit."}, {"icon": "globe", "title": "Responsibility", "text": "We favour responsible sourcing that respects people, communities and the environment."}, {"icon": "star", "title": "Excellence", "text": "We aim for quality in the materials we supply and in the service we provide."}]',
        'steps_items' => '[{"short": "LOI", "title": "Letter of Intent", "icon": "document", "text": "The buyer sends a Letter of Intent with the commodity, quantity, specification, destination and proposed payment terms."}, {"short": "KYC", "title": "Verification", "icon": "shield", "text": "We review company credentials and financial capacity and complete KYC/KYB checks. An NCNDA is signed where needed."}, {"short": "FCO", "title": "Corporate Offer", "icon": "chart", "text": "A Full Corporate Offer sets out price, specification, delivery schedule and commercial terms."}, {"short": "SPA", "title": "Agreement", "icon": "pencil", "text": "Both parties sign a Sales & Purchase Agreement covering legal, financial and delivery obligations."}, {"short": "LC / SBLC", "title": "Payment", "icon": "banknote", "text": "An LC, SBLC or bank guarantee is issued, subject to the contract and bank confirmation."}, {"short": "SGS", "title": "Delivery", "icon": "truck", "text": "Independent inspection and assay, export documents, shipping and final settlement."}]',
        'faq_items' => '[{"q": "Which products do you supply?", "a": "We facilitate the sourcing and supply of gold, copper cathode, Millberry copper wire scrap, aluminum ingots (A7 & A8), titanium, lithium, magnesium and manganese. If you need something else, send us an enquiry."}, {"q": "Who can submit an enquiry?", "a": "Qualified buyers, such as manufacturers, refiners, smelters and established traders, and authorised suppliers with genuine material and documentation."}, {"q": "What information should I include?", "a": "The product and specification, quantity, delivery schedule, destination port, delivery terms (for example CIF or FOB) and your preferred payment instrument."}, {"q": "Do you verify buyers and suppliers?", "a": "Yes. Every counterparty goes through KYC/KYB checks, and material is subject to independent inspection and assay before any transaction proceeds."}, {"q": "Where are you located?", "a": "We have offices in Lekki, Lagos, Nigeria and in Tobyhanna, Pennsylvania, USA, and we work with partners around the world."}]',
        'product_groups' => '[{"key": "precious", "label": "Precious Metals", "icon": "star", "text": "Gold doré and refined gold, with assay reports and chain-of-custody documents."}, {"key": "base", "label": "Base Metals", "icon": "bolt", "text": "Copper cathode, Millberry copper wire scrap and primary aluminum ingots for manufacturing."}, {"key": "critical", "label": "Critical Minerals", "icon": "sparkles", "text": "Titanium, lithium, magnesium and manganese for modern industry and the energy transition."}]',
        'steps_kicker' => 'How it works',
        'steps_title' => 'Six clear steps from enquiry to delivery',
        'faq_title' => 'Questions buyers often ask',
        'faq_intro' => "Can't find your answer? Our team is happy to help.",
        'banner_about_eyebrow' => 'About us',
        'banner_about_heading' => 'Sourcing today, building tomorrow',
        'banner_values_eyebrow' => 'What we stand for',
        'banner_values_heading' => 'Our Values',
        'banner_values_text' => 'The principles that guide how we source, trade and partner, on every deal.',
        'banner_products_eyebrow' => 'Our portfolio',
        'banner_products_heading' => 'Metals & Minerals',
        'banner_products_text' => 'Precious metals, base metals and critical minerals, sourced from verified producers and supplied to qualified buyers worldwide.',
        'banner_gallery_eyebrow' => 'Gallery',
        'banner_gallery_heading' => 'Gallery',
        'banner_gallery_text' => 'A look at our materials, operations and the people behind ZazaOGB.',
        'banner_news_eyebrow' => 'News',
        'banner_news_heading' => 'News & market updates',
        'banner_news_text' => 'Company news and updates on the metals and minerals markets we work in.',
        'banner_contact_eyebrow' => 'Contact',
        'banner_contact_heading' => 'Let\'s talk business',
        'banner_contact_text' => 'Reach our teams in Nigeria and the United States, or send your enquiry and we will reply with next steps.',
        'error_404_title' => 'We couldn\'t find that page',
        'error_404_text' => 'The page you are looking for may have moved or no longer exists. Try one of the links below, or contact our team and we will point you in the right direction.',
        'legal_updated' => '1 December 2026',
        'privacy_text' => '<p>This Privacy Policy explains how {company} ("we", "us") collects, uses and protects personal information when you visit our website or contact us about metals and minerals.</p>
<h2>1. Who we are</h2>
<p>{company} is a metals and minerals sourcing and trading company with offices in Nigeria and the United States. For any privacy question, contact us using the details on our Contact page.</p>
<h2>2. Information we collect</h2>
<ul><li><strong>Enquiry details</strong> you send us: name, company, email, phone or WhatsApp number, country, the product you are interested in and your message.</li><li><strong>Business verification information</strong> you share during a transaction, such as company documents for KYC/KYB checks.</li><li><strong>Website usage information</strong>, such as pages visited, device and browser type, collected through cookies and analytics tools if they are enabled.</li></ul>
<h2>3. How we use your information</h2>
<ul><li>To reply to your enquiry and discuss supply, prices and terms.</li><li>To carry out due diligence (KYC/KYB) and meet legal and compliance duties.</li><li>To prepare offers, agreements and shipping documents.</li><li>To improve our website and services.</li></ul>
<p>We do not sell your personal information.</p>
<h2>4. Sharing your information</h2>
<p>We only share information where needed to complete a transaction or meet the law, for example with inspection companies, banks, logistics partners, professional advisers or authorities. Service providers that host our website or send our emails process data on our behalf under confidentiality obligations.</p>
<h2>5. International transfers</h2>
<p>Because we work between Nigeria, the United States and international markets, your information may be processed in different countries. We take reasonable steps to protect it wherever it is handled.</p>
<h2>6. How long we keep it</h2>
<p>We keep enquiry and transaction records only as long as needed for the purposes above and to meet legal, tax and audit requirements.</p>
<h2>7. Your rights</h2>
<p>Depending on where you live (including under the Nigeria Data Protection Act and other applicable laws), you may ask to see, correct or delete your personal information, or object to how we use it. Contact us and we will respond within a reasonable time.</p>
<h2>8. Cookies</h2>
<p>Our website uses essential cookies to work properly. If analytics or chat tools are switched on, they may set their own cookies. You can control cookies in your browser settings.</p>
<h2>9. Security</h2>
<p>We use reasonable technical and organisational measures to protect your information. No method of sending data over the internet is completely secure.</p>
<h2>10. Changes</h2>
<p>We may update this policy from time to time. The date at the top of this page shows the latest version.</p>',
        'terms_text' => '<p>These Terms of Use apply to your use of the {company} website. By using this website you agree to them.</p>
<h2>1. About this website</h2>
<p>This website gives general information about {company} and the metals and minerals we source and supply. It is not an offer to sell. Any supply is subject to verification, availability, a written agreement and applicable laws.</p>
<h2>2. No binding offer</h2>
<p>Product descriptions, specifications, photos and process steps (such as LOI, KYC, FCO, SPA, LC/SBLC and inspection) are for information only. Prices, quantities, specifications and terms are only binding when set out in a signed Sales &amp; Purchase Agreement.</p>
<h2>3. Due diligence</h2>
<p>We carry out KYC/KYB and other compliance checks on all counterparties and may decline any enquiry or transaction at our discretion, including where information cannot be verified.</p>
<h2>4. Accuracy of information</h2>
<p>We work to keep this website accurate and up to date but make no guarantee that all information is complete or current. You should not rely on it without confirming details with us in writing.</p>
<h2>5. Intellectual property</h2>
<p>The {company} name, logo, text and images on this website belong to us or our licensors. You may not copy or reuse them without our written permission.</p>
<h2>6. Acceptable use</h2>
<p>You must not misuse this website, submit false information, attempt to access it without permission, or use it for fraud or any unlawful purpose.</p>
<h2>7. Links to other websites</h2>
<p>Our website may link to other websites. We are not responsible for their content or practices.</p>
<h2>8. Limitation of liability</h2>
<p>To the extent allowed by law, {company} is not liable for any loss arising from use of this website or reliance on its content.</p>
<h2>9. Governing law</h2>
<p>These terms are governed by the laws of the Federal Republic of Nigeria, unless a signed agreement between us states otherwise.</p>
<h2>10. Changes</h2>
<p>We may update these terms at any time. The date at the top of this page shows the latest version.</p>',
        'whatsapp_ng' => '',
        'whatsapp_us' => '',
        'linkedin_url' => '',
        'facebook_url' => '',
        'instagram_url' => '',
        'x_url' => '',
    ];

    /**
     * Read a setting. Falls back to DEFAULTS when it has never been saved.
     */
    /** Settings that hold an editable list (stored as JSON). */
    public const LISTS = [
        'values_items' => ['icon', 'title', 'text'],
        'steps_items' => ['short', 'title', 'text', 'icon'],
        'faq_items' => ['q', 'a'],
        'product_groups' => ['key', 'label', 'icon', 'text'],
    ];

    /**
     * Read a list setting as an array of rows (falls back to the default list).
     *
     * @return array<int, array<string, string>>
     */
    public static function list(string $key): array
    {
        $rows = json_decode((string) static::get($key), true);
        if (! is_array($rows)) {
            $rows = json_decode((string) (self::DEFAULTS[$key] ?? '[]'), true);
            $rows = is_array($rows) ? $rows : [];
        }

        return array_values(array_filter($rows, 'is_array'));
    }

    /**
     * The fields of one list setting (e.g. faq_items => q, a).
     *
     * @return list<string>
     */
    protected static function listFields(string $key): array
    {
        return self::LISTS[$key] ?? [];
    }

    /**
     * Tidy a list sent from the admin: keep only known fields, plain text, no empty rows.
     */
    public static function cleanList(string $key, ?string $json): string
    {
        $fields = self::listFields($key);
        $rows = json_decode((string) $json, true);
        $clean = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $item = array_fill_keys($fields, '');
            foreach ($fields as $field) {
                $item[$field] = trim(strip_tags((string) ($row[$field] ?? '')));
            }
            $main = $item[$fields[1] ?? ''] ?? '';
            if ($key === 'faq_items') {
                $main = $item['q'] ?? '';
            }
            if ($main === '') {
                continue;
            }
            if ($key === 'product_groups') {
                $item['key'] = Str::slug(($item['key'] ?? '') ?: ($item['label'] ?? '')) ?: 'group-'.count($clean);
            }
            $clean[] = $item;
        }

        return (string) json_encode(array_slice($clean, 0, 40), JSON_UNESCAPED_UNICODE);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $loaded = static::loadAll();

        if (array_key_exists($key, $loaded)) {
            return $loaded[$key];
        }

        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Once::flush();
    }

    /**
     * @return array<string, string|null>
     */
    protected static function loadAll(): array
    {
        return once(function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (\Throwable) {
                return [];
            }
        });
    }
}
