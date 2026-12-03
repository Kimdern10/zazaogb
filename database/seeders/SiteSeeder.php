<?php

namespace Database\Seeders;

use App\Models\Plugin;
use App\Models\Product;
use App\Models\Setting;
use App\Support\PluginRegistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Fills the website with its starting content.
 * Safe to run again: it only adds what is missing and never overwrites
 * anything you have edited in the admin panel.
 *
 *   php artisan db:seed --class=SiteSeeder
 */
class SiteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::DEFAULTS as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (PluginRegistry::all() as $key => $definition) {
            Plugin::firstOrCreate(['key' => $key], [
                'is_enabled' => $definition['enabled'],
                'config' => PluginRegistry::defaults($key),
            ]);
        }

        foreach ($this->products() as $index => $product) {
            Product::firstOrCreate(
                ['slug' => Str::slug($product['name'])],
                $product + ['sort_order' => $index + 1, 'is_published' => true],
            );
        }
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function products(): array
    {
        return [
            [
                'name' => 'Gold',
                'category' => 'precious',
                'summary' => 'Gold doré and bullion from verified producers and refiners.',
                'description' => "Gold (Au) is a precious metal prized for its rarity, lasting value and resistance to tarnish and corrosion. It is held as a store of value by investors and central banks and is also an essential material in electronics, dentistry and high-performance engineering.\n\nGold is traded in several forms, from doré bars produced at the mine site to refined bullion of investment grade purity. Purity, assay certification and chain-of-custody documentation are central to every gold transaction.",
                'characteristics' => 'High Value • Corrosion Resistant • Excellent Conductivity • Highly Malleable',
                'applications' => "Investment & Reserves • Jewellery • Electronics • Dentistry & Medical • Aerospace",
                'sourcing' => 'We facilitate the sourcing and supply of gold doré and refined gold, connecting verified mines, refiners and authorised suppliers with qualified buyers, with assay and documentation reviewed before any transaction proceeds.',
                'image' => null,
            ],
            [
                'name' => 'Copper Cathode',
                'category' => 'base',
                'summary' => 'High-purity Grade A copper cathodes for wire, cable and manufacturing.',
                'description' => "Copper cathode is the primary refined form of copper, produced by electrolytic refining to a purity of about 99.99% copper. Grade A cathodes are the standard feedstock for copper rod, wire and cable, and for a wide range of copper and copper-alloy products.\n\nCopper's outstanding electrical and thermal conductivity makes it critical to power networks, construction, electric vehicles and renewable energy systems.",
                'characteristics' => 'High Purity (99.99% Cu) • Excellent Electrical Conductivity • Thermal Conductivity • Ductile',
                'applications' => 'Wire Rod & Cable • Power Transmission • Construction • Electric Vehicles • Renewable Energy • Electronics',
                'sourcing' => 'We facilitate the sourcing and supply of copper cathodes, connecting verified producers and traders with qualified buyers and manufacturers, with material specifications and certificates of analysis reviewed for every lot.',
                'image' => null,
            ],
            [
                'name' => 'Millberry Copper Wire Scrap',
                'category' => 'base',
                'summary' => 'Clean, bare bright copper wire scrap for refiners and smelters.',
                'description' => "Millberry copper wire scrap, also known as bare bright copper, is clean, unalloyed and uncoated copper wire with a very high copper content, typically 99.9% or higher. It is free of insulation, solder, paint, oxidation and other contaminants.\n\nBecause of its purity, Millberry is one of the most sought-after grades of copper scrap and can be re-melted and refined with minimal processing, making it an efficient and sustainable source of copper.",
                'characteristics' => 'High Copper Content • Clean & Uncoated • Recyclable • Cost-Effective Feedstock',
                'applications' => 'Copper Refining • Smelting • Rod & Wire Production • Foundries • Alloy Manufacturing',
                'sourcing' => 'We facilitate the sourcing and supply of Millberry copper wire scrap, connecting verified recyclers and suppliers with qualified refiners and industrial buyers, with grade and inspection details agreed before shipment.',
                'image' => null,
            ],
            [
                'name' => 'Aluminum Ingot A7 & A8',
                'category' => 'base',
                'summary' => 'Primary aluminum ingots in A7 (99.7%) and A8 (99.8%) grades.',
                'description' => "Aluminum ingots are primary aluminum cast into standard shapes for re-melting. Grade A7 contains a minimum of 99.7% aluminum and grade A8 a minimum of 99.8%, making them suitable feedstock for casting, extrusion, rolling and alloy production.\n\nAluminum is light, strong for its weight, corrosion resistant and fully recyclable, which makes it one of the most widely used metals in transport, construction and packaging.",
                'characteristics' => 'Lightweight • High Purity • Corrosion Resistant • Fully Recyclable',
                'applications' => 'Casting & Extrusion • Automotive & Transport • Construction • Packaging • Electrical • Alloy Production',
                'sourcing' => 'We facilitate the sourcing and supply of A7 and A8 aluminum ingots, connecting verified smelters and suppliers with qualified buyers and manufacturers.',
                'image' => null,
            ],
            [
                'name' => 'Titanium',
                'category' => 'critical',
                'summary' => 'Titanium-bearing minerals such as ilmenite and rutile, and related materials.',
                'description' => "Titanium (Ti) is a high-strength, lightweight, and highly corrosion-resistant metal valued for its exceptional performance in demanding industrial environments. It is widely used across the aerospace, defense, medical, marine, chemical processing, automotive, and advanced manufacturing industries.\n\nTitanium is primarily sourced from titanium-bearing minerals such as ilmenite and rutile, which are processed to produce titanium metal and titanium dioxide (TiO₂). Titanium dioxide is also an important industrial material used extensively in paints, coatings, plastics, paper, and other products.",
                'characteristics' => 'Lightweight • High Strength • Corrosion Resistant • Heat Resistant',
                'applications' => 'Aerospace & Defense • Medical Equipment • Marine & Offshore • Automotive • Chemical Processing • Industrial Manufacturing',
                'sourcing' => 'We facilitate the sourcing and supply of quality titanium-bearing minerals and related materials, connecting verified producers and suppliers with qualified buyers and industrial partners.',
                'image' => 'images/products/titanium.jpg',
            ],
            [
                'name' => 'Lithium',
                'category' => 'critical',
                'summary' => 'Lithium-bearing minerals for the battery and energy storage supply chain.',
                'description' => "Lithium (Li) is the lightest metal and a critical mineral for the global energy transition. It is a key ingredient in the rechargeable batteries that power electric vehicles, mobile devices and grid-scale energy storage.\n\nLithium is sourced from hard-rock minerals such as spodumene and lepidolite found in pegmatite deposits, and from lithium-rich brines. Mineral concentrates are processed into lithium carbonate and lithium hydroxide for battery manufacturing.",
                'characteristics' => 'Lightest Metal • High Energy Density • Highly Reactive • Critical Mineral',
                'applications' => 'EV Batteries • Energy Storage • Consumer Electronics • Ceramics & Glass • Lubricating Greases • Pharmaceuticals',
                'sourcing' => 'We facilitate the sourcing and supply of lithium-bearing minerals and concentrates, connecting verified producers with qualified buyers, processors and battery supply chain partners.',
                'image' => null,
            ],
            [
                'name' => 'Magnesium',
                'category' => 'critical',
                'summary' => 'Magnesium metal and magnesium-bearing minerals for alloys and industry.',
                'description' => "Magnesium (Mg) is the lightest structural metal, about a third lighter than aluminum. It is widely used as an alloying element, particularly with aluminum, and in die-cast parts where weight savings matter.\n\nMagnesium is produced from minerals such as dolomite and magnesite and from seawater and brines. It is also used in steel desulphurisation and in refractory materials for high-temperature industries.",
                'characteristics' => 'Ultra Lightweight • Good Strength-to-Weight • Easily Machined • Recyclable',
                'applications' => 'Aluminum Alloys • Automotive Die Casting • Aerospace • Steel Desulphurisation • Refractories • Electronics',
                'sourcing' => 'We facilitate the sourcing and supply of magnesium and magnesium-bearing minerals, connecting verified producers and suppliers with qualified buyers and industrial partners.',
                'image' => null,
            ],
            [
                'name' => 'Manganese',
                'category' => 'critical',
                'summary' => 'Manganese ore for steelmaking, alloys and battery materials.',
                'description' => "Manganese (Mn) is essential to steelmaking, where it improves strength, hardness and wear resistance and removes impurities. The great majority of the world's manganese is used by the steel industry, mainly as ferromanganese and silicomanganese alloys.\n\nManganese is mined from ores such as pyrolusite and is increasingly important in battery chemistries, as well as in fertilisers, chemicals and water treatment.",
                'characteristics' => 'Strengthens Steel • Hard & Wear Resistant • Alloying Element • Critical Mineral',
                'applications' => 'Steel & Ferroalloys • Batteries • Chemicals • Fertilisers & Agriculture • Water Treatment',
                'sourcing' => 'We facilitate the sourcing and supply of manganese ore and related materials, connecting verified mines and suppliers with qualified buyers and steel and alloy producers.',
                'image' => null,
            ],
        ];
    }
}
