<?php

use App\Models\Post;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

/**
 * Nine starter news posts: guides to the products and trade process, plus foundation and responsible-sourcing posts.
 * Photos are free Unsplash photos, downloaded once into public/images/stock (not kept in Git).
 * Edit or delete any of them in Admin → News.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->posts() as $post) {
            if (Post::withTrashed()->where('slug', $post['slug'])->exists()) {
                continue;
            }

            $path = "images/stock/news-{$post['photo']}.webp";
            $image = is_file(public_path($path)) || $this->download($post['photo'], public_path($path)) ? $path : null;

            Post::create([
                'title' => $post['title'],
                'slug' => $post['slug'],
                'excerpt' => $post['excerpt'],
                'body' => $post['body'],
                'image' => $image,
                'published_at' => $post['date'],
                'is_published' => true,
            ]);
        }
    }

    public function down(): void
    {
        Post::withTrashed()->whereIn('slug', array_column($this->posts(), 'slug'))->forceDelete();
    }

    private function download(string $id, string $target): bool
    {
        try {
            $response = Http::timeout(20)->get("https://images.unsplash.com/{$id}", [
                'fit' => 'crop', 'w' => 1200, 'h' => 800, 'q' => 65, 'fm' => 'webp',
            ]);
            if (! $response->successful() || strlen($response->body()) < 1000) {
                return false;
            }
            File::ensureDirectoryExists(dirname($target));
            file_put_contents($target, $response->body());

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /**
     * @return array<int, array{title: string, slug: string, excerpt: string, body: string, photo: string, date: string}>
     */
    private function posts(): array
    {
        return [
            [
                'title' => 'Welcome to ZazaOGB Metals and Minerals',
                'slug' => 'welcome-to-zazaogb-metals-and-minerals',
                'date' => '2026-12-05',
                'photo' => 'photo-1606185540834-d6e7483ee1a4',
                'excerpt' => 'Our new website is live. Here is who we are, what we supply and how buyers and suppliers can work with us.',
                'body' => '<p>We are pleased to welcome you to the new website of ZazaOGB Metals and Minerals. This is where buyers, suppliers and partners can learn about our work, explore our products and send us their requirements.</p>'
                    .'<h2>Who we are</h2><p>ZazaOGB is a metals and minerals sourcing and trading company with offices in Lagos, Nigeria and Pennsylvania, USA. We connect verified producers, refiners and recyclers with qualified industrial buyers, traders and manufacturers around the world.</p>'
                    .'<h2>What we supply</h2><ul><li><strong>Precious metals:</strong> gold doré and refined gold</li><li><strong>Base metals:</strong> copper cathode, Millberry copper wire scrap, and aluminum ingots (A7 and A8)</li><li><strong>Critical minerals:</strong> titanium, lithium, magnesium and manganese</li></ul>'
                    .'<h2>How we work</h2><p>Every opportunity follows a clear six-step process: Letter of Intent, verification (KYC/KYB), Full Corporate Offer, Sales &amp; Purchase Agreement, a bank payment instrument, and independent inspection before delivery. This protects both sides and keeps every transaction transparent.</p>'
                    .'<p>Over the coming weeks we will share guides to our products, the trade process and our approach to responsible sourcing here in our news section.</p>'
                    .'<p>If you are a buyer or an authorised supplier, we would be glad to hear from you. Send your requirements through our <a href="/contact">contact page</a> and our team will reply with next steps.</p>',
            ],
            [
                'title' => 'Copper Cathode Explained: What "Grade A" Really Means',
                'slug' => 'copper-cathode-explained-grade-a',
                'date' => '2026-12-02',
                'photo' => 'photo-1773126378915-793b5c48fb38',
                'excerpt' => 'Copper cathode is the starting point for most of the world\'s copper wire and cable. Here is what buyers should check before they order.',
                'body' => '<p>Copper cathode is the main form in which refined copper is traded. It is produced by electrolytic refining, where copper is deposited onto plates until it reaches a very high purity. The finished sheets are the raw material for copper rod, wire, cable and many copper alloys.</p>'
                    .'<h2>What Grade A means</h2><p>"Grade A" copper cathode contains at least <strong>99.99% copper</strong> and meets recognised standards such as <strong>BS EN 1978 (Cu-CATH-1)</strong> or <strong>ASTM B115 Grade 1</strong>. These standards also set strict limits for impurities such as lead, sulphur, silver and iron, which can affect how the copper performs when it is drawn into wire.</p>'
                    .'<h2>What buyers should ask for</h2><ul><li><strong>Certificate of Analysis (COA):</strong> the chemical results for the lot, ideally from the producer and confirmed by independent inspection.</li><li><strong>Producer and brand:</strong> where the cathode was refined.</li><li><strong>Packing details:</strong> cathode is usually strapped in bundles of about two to three tonnes.</li><li><strong>Inspection:</strong> an independent inspection company should confirm weight and quality at loading.</li></ul>'
                    .'<h2>Where it is used</h2><p>Grade A cathode goes into power cables, building wire, electric motors, electric vehicles, renewable energy systems and electronics. Its outstanding electrical conductivity is why demand stays strong as the world electrifies.</p>'
                    .'<p>Looking for copper cathode? Send us the quantity, destination port and preferred delivery terms through our <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'Millberry Copper Wire Scrap: A Buyer\'s Guide',
                'slug' => 'millberry-copper-wire-scrap-buyers-guide',
                'date' => '2026-11-28',
                'photo' => 'photo-1584774354932-62ceb99e6053',
                'excerpt' => 'Millberry, also called bare bright copper, is one of the most valuable grades of copper scrap. Here is how to recognise good material.',
                'body' => '<p>Millberry copper wire scrap, often called <strong>bare bright copper</strong>, is clean, bare, unalloyed copper wire. Because it is so pure, refiners and smelters can melt it down with very little processing, which makes it one of the most sought-after grades of copper scrap.</p>'
                    .'<h2>What good Millberry looks like</h2><ul><li>Bright, shiny copper with no insulation, coating, paint or plating</li><li>No solder, brass, burnt wire or heavy oxidation</li><li>Free of other metals and non-metal contamination</li><li>Typically a copper content of around 99.9%</li></ul>'
                    .'<p>Wire that is tinned, painted, burnt or mixed with other materials belongs to lower grades and is priced lower.</p>'
                    .'<h2>How to protect yourself as a buyer</h2><ul><li>Ask for clear, recent photos and videos of the actual material.</li><li>Agree the exact grade and specification in writing before shipment.</li><li>Use independent inspection at loading to confirm grade and weight.</li><li>Be careful with offers priced far below the market. In scrap trading, unrealistic prices are a common warning sign.</li></ul>'
                    .'<h2>Why it matters</h2><p>Recycled copper uses far less energy than producing new copper from ore, and Millberry is one of the most efficient ways to bring copper back into use for rod, wire and alloy production.</p>'
                    .'<p>Need Millberry copper? Tell us your quantity and destination through our <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'A7 vs A8 Aluminum Ingots: Which Grade Do You Need?',
                'slug' => 'a7-vs-a8-aluminum-ingots',
                'date' => '2026-11-25',
                'photo' => 'photo-1681108212545-04cabe9cf771',
                'excerpt' => 'A7 and A8 are the two most common grades of primary aluminum ingot. The difference is small on paper but matters to manufacturers.',
                'body' => '<p>Primary aluminum ingots are cast from freshly smelted aluminum and sold to foundries, extruders and alloy makers for re-melting. The two grades buyers ask about most often are <strong>A7</strong> and <strong>A8</strong>.</p>'
                    .'<h2>The difference</h2><ul><li><strong>A7:</strong> at least 99.7% aluminum. This is the most widely traded grade, similar to the P1020A standard.</li><li><strong>A8:</strong> at least 99.8% aluminum, with tighter limits on impurities such as iron and silicon.</li></ul>'
                    .'<h2>Which one to choose</h2><p>A7 suits most casting, extrusion and general alloy work, and is usually the more economical choice. A8 is preferred where higher purity matters, for example in some electrical applications and specialised alloys. Your production team or the alloy specification you work to will usually decide.</p>'
                    .'<h2>What to check before buying</h2><ul><li>Certificate of Analysis showing aluminum, iron and silicon content</li><li>Ingot and bundle weights, and how the bundles are strapped</li><li>Producer or smelter of origin</li><li>Independent inspection of quality and weight at loading</li></ul>'
                    .'<p>Aluminum is light, strong for its weight, corrosion-resistant and fully recyclable, which is why it is used everywhere from vehicles and buildings to packaging.</p>'
                    .'<p>Request a quote for A7 or A8 ingots through our <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'How to Check a Gold Supplier Before You Buy',
                'slug' => 'how-to-check-a-gold-supplier',
                'date' => '2026-11-21',
                'photo' => 'photo-1610375461246-83df859d849d',
                'excerpt' => 'Gold attracts genuine sellers and fraudsters alike. These checks help buyers tell the difference before any money moves.',
                'body' => '<p>Gold is one of the most valuable materials in the world, and that makes it a target for fraud. Whether you are buying doré from a mine or refined bars, careful checks protect your money and your reputation.</p>'
                    .'<h2>Know what you are buying</h2><ul><li><strong>Doré:</strong> semi-pure gold bars produced at the mine, which still need refining. Purity varies, so an assay is essential.</li><li><strong>Refined gold:</strong> bars of high purity from a refinery, usually 99.5% or 99.99% gold.</li></ul>'
                    .'<h2>Checks every buyer should make</h2><ul><li><strong>Company verification:</strong> registration documents, directors and a real office you can visit or confirm.</li><li><strong>Legal permits:</strong> mining and export permits from the relevant authorities.</li><li><strong>Independent assay:</strong> purity tested by an accredited laboratory or refinery, not only by the seller.</li><li><strong>Chain of custody:</strong> documents showing where the gold came from and how it moved.</li><li><strong>Secure payment:</strong> use bank instruments and agreed contract terms, never cash in advance to unknown parties.</li></ul>'
                    .'<h2>Common warning signs</h2><ul><li>Prices far below the international market price</li><li>Requests for "fees" before you can inspect the gold</li><li>Refusal to allow independent inspection or assay</li><li>Pressure to decide quickly, or deals arranged only over messaging apps</li></ul>'
                    .'<p>At ZazaOGB, every counterparty goes through KYC/KYB checks, and material is independently inspected and assayed before a transaction proceeds. To discuss gold supply, contact us through our <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'LOI, FCO and SPA: The Commodity Trade Documents Explained',
                'slug' => 'loi-fco-spa-commodity-trade-documents',
                'date' => '2026-11-18',
                'photo' => 'photo-1763729805496-b5dbf7f00c79',
                'excerpt' => 'New to metals trading? These are the documents that take a deal from first enquiry to signed contract.',
                'body' => '<p>Metals and minerals deals follow a series of documents. Each one moves the deal a step closer to delivery and protects both buyer and seller. Here are the ones you will meet most often.</p>'
                    .'<h2>LOI: Letter of Intent</h2><p>The buyer\'s first formal step. It states the product, specification, quantity, delivery terms (such as CIF or FOB), destination and proposed payment method. It shows serious interest but is usually not a binding contract.</p>'
                    .'<h2>NCNDA: Non-Circumvention, Non-Disclosure Agreement</h2><p>Often signed when intermediaries are involved. It protects the parties\' contacts and confidential information.</p>'
                    .'<h2>FCO: Full Corporate Offer</h2><p>The seller\'s formal offer in response to the LOI. It sets out price, specification, quantity, delivery schedule, inspection arrangements and payment terms.</p>'
                    .'<h2>SPA: Sales and Purchase Agreement</h2><p>The binding contract. It covers every legal, financial, quality and delivery obligation, as well as what happens if something goes wrong.</p>'
                    .'<h2>Supporting documents</h2><ul><li><strong>KYC/KYB documents:</strong> company registration and identity checks on both sides</li><li><strong>Certificate of Analysis:</strong> the quality of the material</li><li><strong>Inspection report:</strong> independent confirmation of quality and quantity</li><li><strong>Shipping documents:</strong> such as the bill of lading and certificate of origin</li></ul>'
                    .'<p>Our six-step process follows this path from LOI to delivery. If you are ready to start, send your Letter of Intent or requirements through our <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'Letter of Credit vs SBLC: Paying Safely in Metals Trade',
                'slug' => 'letter-of-credit-vs-sblc',
                'date' => '2026-11-14',
                'photo' => 'photo-1486406146926-c627a92ad1ab',
                'excerpt' => 'Bank payment instruments let buyers and sellers who have never met trade with confidence. Here is how the two most common ones work.',
                'body' => '<p>In international metals trade, buyer and seller are often in different countries and have never worked together before. Bank payment instruments bridge that gap of trust. The two you will hear about most are the <strong>Letter of Credit (LC)</strong> and the <strong>Standby Letter of Credit (SBLC)</strong>.</p>'
                    .'<h2>Letter of Credit (LC)</h2><p>An LC is the buyer\'s bank\'s promise to pay the seller once the seller presents documents that match the terms of the credit, for example the bill of lading, inspection certificate and invoice. Most LCs follow the international rules known as <strong>UCP 600</strong>. The seller is paid against compliant documents, and the buyer knows payment is only made when shipment is proven.</p>'
                    .'<h2>Standby Letter of Credit (SBLC)</h2><p>An SBLC works more like a guarantee. The seller is normally paid directly by the buyer, and the SBLC is only drawn if the buyer fails to pay as agreed. SBLCs are usually issued under <strong>ISP98</strong> or UCP 600 rules.</p>'
                    .'<h2>Which is better?</h2><p>An LC gives the seller the strongest certainty for each shipment. An SBLC can be simpler for repeat shipments between parties who already trust each other. The right choice depends on the deal, the amounts involved and both banks.</p>'
                    .'<h2>A word of caution</h2><p>Be wary of offers involving "leased" or "monetised" bank instruments, or requests to pay fees to obtain one. Always confirm an instrument directly with the issuing bank through official channels.</p>'
                    .'<p>Our transactions use LC, SBLC or bank guarantees subject to contract and bank confirmation. Speak to our team through the <a href="/contact">contact page</a>.</p>',
            ],
            [
                'title' => 'Why Responsible Sourcing Matters in Metals and Minerals',
                'slug' => 'why-responsible-sourcing-matters',
                'date' => '2026-11-11',
                'photo' => 'photo-1652303518379-c0ef1c9fb2b1',
                'excerpt' => 'Buyers increasingly want to know where their metals come from. Responsible sourcing protects people, communities and businesses alike.',
                'body' => '<p>Every tonne of copper, every bar of gold and every batch of lithium starts somewhere: in a mine, a community and a landscape. Responsible sourcing means making sure that what we trade does not come at an unacceptable cost to the people and places involved.</p>'
                    .'<h2>Why it matters to buyers</h2><ul><li><strong>Regulation:</strong> more countries and companies expect proof of where materials come from.</li><li><strong>Reputation:</strong> manufacturers do not want their products linked to conflict, child labour or environmental damage.</li><li><strong>Reliability:</strong> well-run, legal operations are more dependable suppliers over the long term.</li></ul>'
                    .'<h2>What responsible sourcing looks like in practice</h2><ul><li>Checking that suppliers hold the right licences and permits</li><li>Knowing who you are dealing with through KYC/KYB checks</li><li>Keeping chain-of-custody documents from mine to buyer</li><li>Following recognised frameworks such as the <strong>OECD Due Diligence Guidance</strong> for responsible mineral supply chains</li><li>Paying attention to worker safety and the effect on local communities</li></ul>'
                    .'<h2>Our approach</h2><p>At ZazaOGB we review the supplier, the material and the documents behind every opportunity before it moves forward. We believe that the best supply chains are the ones that leave the communities around them better off, and that belief is the basis of our foundation work.</p>'
                    .'<p>Read more about our foundation on our <a href="/foundation">Foundation page</a>.</p>',
            ],
            [
                'title' => 'Our Foundation: Small Actions, Lasting Impact',
                'slug' => 'our-foundation-small-actions-lasting-impact',
                'date' => '2026-11-07',
                'photo' => 'photo-1473649085228-583485e6e4d7',
                'excerpt' => 'We are building a community programme for the regions our metals and minerals come from. Here are the four areas it will focus on.',
                'body' => '<p>Behind every shipment of metals and minerals are people, families and local economies. Many of the regions that supply the world\'s raw materials still face gaps in education, healthcare, safe working conditions and opportunity. As a company that connects these regions with global buyers, we believe we have a part to play in closing those gaps.</p>'
                    .'<h2>Four areas of focus</h2><ul><li><strong>Education:</strong> supporting schools, learning materials and scholarships for young people in mining communities.</li><li><strong>Health and safety:</strong> promoting safer working practices and better access to basic healthcare for workers and their families.</li><li><strong>Skills and livelihoods:</strong> helping local people, especially women and young people, build practical skills that create income beyond mining.</li><li><strong>Environment:</strong> encouraging responsible practices that protect land and water for future generations.</li></ul>'
                    .'<h2>How we will work</h2><p>Our approach is simple: listen to communities first, work with trusted local partners, and focus on small, practical actions that make a lasting difference. We will share our projects, partners and results on our Foundation page as they launch.</p>'
                    .'<h2>Partner with us</h2><p>If your organisation works with mining communities, or you would like to support this work, we would be glad to hear from you through our <a href="/contact">contact page</a>.</p>'
                    .'<p>Learn more on our <a href="/foundation">Foundation page</a>.</p>',
            ],
        ];
    }
};
