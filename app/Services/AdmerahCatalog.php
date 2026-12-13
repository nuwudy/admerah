<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class AdmerahCatalog
{
    public static function categories(): array
    {
        return [
            [
                'slug' => 'fragrances',
                'name' => 'Perfumes & Attars',
                'tagline' => 'Alcohol-Free Attars & Extrait de Parfum',
                'description' => 'Rare Cambodian oud, warm amber, damask rose, and hand-blended discovery sets crafted for enduring sillage.',
                'image' => '/images/signature-perfume.jpg',
                'count' => 5,
            ],
            [
                'slug' => 'wallets',
                'name' => 'Leather Wallets',
                'tagline' => 'Full-Grain Italian Calfskin',
                'description' => 'Hand-burnished edges, saddle stitching, and RFID-shielded silhouettes accented with brushed champagne gold.',
                'image' => '/images/leather-wallet.jpg',
                'count' => 2,
            ],
            [
                'slug' => 'bags',
                'name' => 'Leather Bags',
                'tagline' => 'Architectural Carryalls & Satchels',
                'description' => 'Structured totes, executive satchels, and weekenders cut from vegetable-tanned obsidian hides.',
                'image' => '/images/leather-bag.jpg',
                'count' => 2,
            ],
            [
                'slug' => 'apparel',
                'name' => 'Luxury Apparel',
                'tagline' => 'Tailored Cashmere, Silk & Merino',
                'description' => 'Quiet-luxury menswear and womenswear sculpted in midnight wool, mulberry silk, and warm metallic tones.',
                'image' => '/images/luxury-apparel.jpg',
                'count' => 3,
            ],
        ];
    }

    public static function products(): array
    {
        try {
            if (Schema::hasTable('products')) {
                $dbProducts = Product::where('is_active', true)->latest('id')->get();
                if ($dbProducts->isNotEmpty()) {
                    return $dbProducts->map(fn (Product $p) => $p->toCatalogArray())->all();
                }
            }
        } catch (\Throwable) {
            // Fallback to default catalog if DB is unavailable
        }

        return self::defaultProducts();
    }

    public static function defaultProducts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'ultimate-discovery-pack',
                'name' => 'Ultimate Discovery Pack',
                'subtitle' => '9 + 1 Free · 10 × 3ml Attar Samples',
                'category' => 'fragrances',
                'category_label' => 'Perfumes & Attars',
                'gender' => 'unisex',
                'price' => 786,
                'compare_price' => 1090,
                'badge' => 'Best Value · 9+1 Free',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/ultimate-discovery-pack.jpg',
                'gallery' => [
                    '/images/ultimate-discovery-pack.jpg',
                    '/images/oud-royale-attar.jpg',
                    '/images/introduction-pack.jpg',
                ],
                'variants' => ['Curated Royal Mix', 'Woody & Oud Selection', 'Floral & Amber Selection'],
                'short_description' => 'Explore a world of fragrances and find your signature scent with ten 3ml concentrated attar vials presented in our matte obsidian & gold gift box.',
                'details' => [
                    'Contents' => '10 × 3ml Pure Attar Roll-On Samples (9 + 1 Complimentary)',
                    'Concentration' => '100% Alcohol-Free Concentrated Perfume Oil',
                    'Longevity' => '12–18 Hours Skin Sillage',
                    'Presentation' => 'Embossed Matte Black & Gold Foil Collector Box',
                ],
                'notes' => [
                    'Top' => 'Saffron, Bergamot, Pink Pepper',
                    'Heart' => 'Assam Oud, Damask Rose, Cardamom',
                    'Base' => 'Mysore Sandalwood, Black Amber, White Musk',
                ],
            ],
            [
                'id' => 2,
                'slug' => 'introduction-pack',
                'name' => 'Introduction Pack',
                'subtitle' => '3 + 1 Free · 4 × 3ml Sample Pack',
                'category' => 'fragrances',
                'category_label' => 'Perfumes & Attars',
                'gender' => 'unisex',
                'price' => 313,
                'compare_price' => 440,
                'badge' => '3 + 1 Free',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/introduction-pack.jpg',
                'gallery' => [
                    '/images/introduction-pack.jpg',
                    '/images/oud-royale-attar.jpg',
                    '/images/ultimate-discovery-pack.jpg',
                ],
                'variants' => ['Signature Quartet', 'Evening Oud Edit', 'Fresh & Musk Edit'],
                'short_description' => 'Try, explore, and discover your signature Admerah blend with four 3ml artisanal attars crafted for effortless daily luxury.',
                'details' => [
                    'Contents' => '4 × 3ml Pure Attar Roll-On Vials (3 + 1 Free)',
                    'Concentration' => '100% Alcohol-Free Fine Attar Blends',
                    'Customization' => 'Choose Your Own 4 Fragrances',
                    'Presentation' => 'Signature Obsidian & Gold Sleeve Box',
                ],
                'notes' => [
                    'Top' => 'Sicilian Citrus, Warm Spice',
                    'Heart' => 'Royal Oud, Velvet Jasmine',
                    'Base' => 'Golden Amber, Cedarwood',
                ],
            ],
            [
                'id' => 3,
                'slug' => 'oud-royale-attar',
                'name' => 'Oud Royale — Attar Collection',
                'subtitle' => '12ml Pure Concentrated Oil · Custom Crest',
                'category' => 'fragrances',
                'category_label' => 'Perfumes & Attars',
                'gender' => 'unisex',
                'price' => 1299,
                'compare_price' => 1599,
                'badge' => 'Signature Attar',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/oud-royale-attar.jpg',
                'gallery' => [
                    '/images/oud-royale-attar.jpg',
                    '/images/signature-perfume.jpg',
                ],
                'variants' => ['Option A · Gold Crest', 'Option B · Black Crest', 'Option C · Ivory Clean Crest'],
                'short_description' => 'Our flagship aged oudh attar housed in crystal glass with a burnished gold cap and your choice of bespoke Admerah crest label finish.',
                'details' => [
                    'Volume' => '12ml Crystal Roll-On Flacon',
                    'Label Finish' => 'Embossed Gold, Obsidian Black, or Clean Ivory Crest',
                    'Origin' => 'Small-Batch Macerated for 90 Days',
                    'Bottle' => 'Heavyweight Faceted Glass with Brushed Gold Cap',
                ],
                'notes' => [
                    'Top' => 'Kashmiri Saffron, Nutmeg',
                    'Heart' => 'Aged Agarwood, Turkish Rose',
                    'Base' => 'Smoked Leather, Labdanum, Golden Amber',
                ],
            ],
            [
                'id' => 4,
                'slug' => 'amber-nocturne-edp',
                'name' => 'Amber Nocturne — Extrait de Parfum',
                'subtitle' => '100ml · Men’s Reserve Fragrance',
                'category' => 'fragrances',
                'category_label' => 'Perfumes & Attars',
                'gender' => 'men',
                'price' => 3499,
                'compare_price' => 4200,
                'badge' => 'Men’s Reserve',
                'featured' => true,
                'bestseller' => false,
                'image' => '/images/signature-perfume.jpg',
                'gallery' => [
                    '/images/signature-perfume.jpg',
                    '/images/oud-royale-attar.jpg',
                ],
                'variants' => ['50ml Extrait', '100ml Extrait'],
                'short_description' => 'A commanding nocturnal fragrance uniting dark smoked oud, Calabrian bergamot, and molten ambergris for unmistakable presence.',
                'details' => [
                    'Volume' => '100ml Extrait de Parfum (30% Oil Concentration)',
                    'Profile' => 'Woody · Spicy · Amber',
                    'Atomizer' => 'Fine-Mist Brushed Gold French Sprayer',
                    'Occasion' => 'Evening, Formal & Winter Wear',
                ],
                'notes' => [
                    'Top' => 'Calabrian Bergamot, Black Pepper, Saffron',
                    'Heart' => 'Smoked Oud, Incense Resin, Cypriol',
                    'Base' => 'Mysore Sandalwood, Black Amber, Suede',
                ],
            ],
            [
                'id' => 5,
                'slug' => 'velvet-rose-gold-edp',
                'name' => 'Velvet Rose & Gold — Eau de Parfum',
                'subtitle' => '100ml · Women’s Couture Fragrance',
                'category' => 'fragrances',
                'category_label' => 'Perfumes & Attars',
                'gender' => 'women',
                'price' => 3299,
                'compare_price' => 3950,
                'badge' => 'Women’s Couture',
                'featured' => false,
                'bestseller' => true,
                'image' => '/images/signature-perfume.jpg',
                'gallery' => [
                    '/images/signature-perfume.jpg',
                    '/images/introduction-pack.jpg',
                ],
                'variants' => ['50ml EDP', '100ml EDP'],
                'short_description' => 'Luminous Damask rose petals enveloped in warm cashmere wood, Madagascar vanilla, and a whisper of golden oud.',
                'details' => [
                    'Volume' => '100ml Eau de Parfum (22% Oil Concentration)',
                    'Profile' => 'Floral · Oriental · Musk',
                    'Longevity' => '10–14 Hours',
                    'Occasion' => 'Day-to-Evening Elegance',
                ],
                'notes' => [
                    'Top' => 'Pink Pepper, Mandarin Blossom, Pear',
                    'Heart' => 'Damask Rose, Night Jasmine, Cashmere Wood',
                    'Base' => 'Madagascar Vanilla, Golden Oud, White Musk',
                ],
            ],
            [
                'id' => 6,
                'slug' => 'sovereign-bifold-wallet',
                'name' => 'Sovereign Full-Grain Bifold Wallet',
                'subtitle' => 'Italian Calfskin · RFID Shielded',
                'category' => 'wallets',
                'category_label' => 'Leather Wallets',
                'gender' => 'men',
                'price' => 2899,
                'compare_price' => 3499,
                'badge' => 'Handcrafted',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/leather-wallet.jpg',
                'gallery' => [
                    '/images/leather-wallet.jpg',
                ],
                'variants' => ['Obsidian Black', 'Deep Espresso', 'Cognac Amber'],
                'short_description' => 'Sculpted from single-piece full-grain Italian calfskin with hand-painted edges, eight card slots, and subtle brushed-gold corner hardware.',
                'details' => [
                    'Leather' => '100% Full-Grain Vegetable-Tanned Calfskin',
                    'Capacity' => '8 Card Slots, 2 Hidden Pockets, Dual Note Sleeves',
                    'Security' => 'Integrated RFID & NFC Protection Lining',
                    'Dimensions' => '11.2 × 9.0 × 1.4 cm · Gift Box Included',
                ],
                'notes' => null,
            ],
            [
                'id' => 7,
                'slug' => 'aurelia-slim-cardholder',
                'name' => 'Aurelia Slim Leather Cardholder',
                'subtitle' => 'Pebbled Calfskin · Champagne Gold Clasp',
                'category' => 'wallets',
                'category_label' => 'Leather Wallets',
                'gender' => 'women',
                'price' => 1999,
                'compare_price' => 2499,
                'badge' => 'Atelier Edition',
                'featured' => false,
                'bestseller' => false,
                'image' => '/images/leather-wallet.jpg',
                'gallery' => [
                    '/images/leather-wallet.jpg',
                ],
                'variants' => ['Obsidian & Gold', 'Espresso & Gold'],
                'short_description' => 'An ultra-sleek silhouette designed for evening clutches and daily essentials, finished with silk-twill lining and brushed gold accents.',
                'details' => [
                    'Leather' => 'Supple Pebbled Full-Grain Calfskin',
                    'Capacity' => '6 Card Slots + Central Zipped Coin Compartment',
                    'Hardware' => 'Solid Brushed Champagne-Gold Brass',
                    'Dimensions' => '10.5 × 7.8 × 0.8 cm',
                ],
                'notes' => null,
            ],
            [
                'id' => 8,
                'slug' => 'monarch-structured-tote',
                'name' => 'Monarch Structured Leather Tote',
                'subtitle' => 'Obsidian Calfskin · Suede Interior',
                'category' => 'bags',
                'category_label' => 'Leather Bags',
                'gender' => 'women',
                'price' => 8499,
                'compare_price' => 9999,
                'badge' => 'Signature Leather',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/leather-bag.jpg',
                'gallery' => [
                    '/images/leather-bag.jpg',
                ],
                'variants' => ['Obsidian Black', 'Dark Espresso'],
                'short_description' => 'Architectural elegance crafted in structured full-grain leather with hand-stitched rolled handles, suede interior, and brushed gold clasps.',
                'details' => [
                    'Exterior' => 'Structured Full-Grain Calfskin Leather',
                    'Interior' => 'Champagne Suede Lining with Zipped Organizer',
                    'Hardware' => 'Custom Admerah Brushed Gold Clasps & Feet',
                    'Dimensions' => '36 × 27 × 14 cm · Fits 14" Laptop',
                ],
                'notes' => null,
            ],
            [
                'id' => 9,
                'slug' => 'nomad-executive-satchel',
                'name' => 'Nomad Executive Leather Satchel',
                'subtitle' => 'Vegetable-Tanned Saddle Leather',
                'category' => 'bags',
                'category_label' => 'Leather Bags',
                'gender' => 'men',
                'price' => 9299,
                'compare_price' => 11200,
                'badge' => 'Limited Run',
                'featured' => true,
                'bestseller' => false,
                'image' => '/images/leather-bag.jpg',
                'gallery' => [
                    '/images/leather-bag.jpg',
                ],
                'variants' => ['Obsidian Black', 'Roasted Walnut'],
                'short_description' => 'Built for boardrooms and international departures alike. Heavyweight vegetable-tanned hide that develops a rich golden patina with time.',
                'details' => [
                    'Exterior' => 'Full-Grain Vegetable-Tanned Saddle Leather',
                    'Storage' => 'Padded 15" Laptop Compartment & Trolley Sleeve',
                    'Strap' => 'Detachable Leather-Backed Shoulder Strap',
                    'Dimensions' => '40 × 29 × 11 cm',
                ],
                'notes' => null,
            ],
            [
                'id' => 10,
                'slug' => 'obsidian-cashmere-overcoat',
                'name' => 'Obsidian Cashmere-Blend Overcoat',
                'subtitle' => 'Double-Faced Wool & Cashmere · Tailored Fit',
                'category' => 'apparel',
                'category_label' => 'Luxury Apparel',
                'gender' => 'men',
                'price' => 12999,
                'compare_price' => 15500,
                'badge' => 'Winter Atelier',
                'featured' => true,
                'bestseller' => false,
                'image' => '/images/luxury-apparel.jpg',
                'gallery' => [
                    '/images/luxury-apparel.jpg',
                ],
                'variants' => ['S', 'M', 'L', 'XL'],
                'short_description' => 'A commanding floor-skimming silhouette tailored from double-faced Italian wool and cashmere with hand-finished lapel stitching and horn buttons.',
                'details' => [
                    'Fabric' => '80% Virgin Wool, 20% Mongolian Cashmere',
                    'Lining' => 'Half-Lined Jacquard Champagne Bemberg Cupro',
                    'Cut' => 'Structured Shoulder, Tailored Single-Breasted',
                    'Care' => 'Specialist Dry Clean Only',
                ],
                'notes' => null,
            ],
            [
                'id' => 11,
                'slug' => 'champagne-silk-evening-blazer',
                'name' => 'Champagne Silk-Blend Evening Blazer',
                'subtitle' => 'Mulberry Silk & Virgin Wool · Couture Drape',
                'category' => 'apparel',
                'category_label' => 'Luxury Apparel',
                'gender' => 'women',
                'price' => 9899,
                'compare_price' => 11900,
                'badge' => 'Runway Piece',
                'featured' => true,
                'bestseller' => true,
                'image' => '/images/luxury-apparel.jpg',
                'gallery' => [
                    '/images/luxury-apparel.jpg',
                ],
                'variants' => ['XS', 'S', 'M', 'L'],
                'short_description' => 'Fluid luxury for candlelit evenings. Woven in luminous champagne silk-wool with sculpted peak lapels and concealed gold-tone cuff buttons.',
                'details' => [
                    'Fabric' => '55% Mulberry Silk, 45% Fine Virgin Wool',
                    'Details' => 'Satin Peak Lapels & Bespoke Gold Cuff Buttons',
                    'Cut' => 'Cinch-Waist Tailored Silhouette',
                    'Care' => 'Specialist Dry Clean Only',
                ],
                'notes' => null,
            ],
            [
                'id' => 12,
                'slug' => 'midnight-merino-knit',
                'name' => 'Midnight Fine Merino Turtleneck',
                'subtitle' => '100% Extra-Fine Australian Merino',
                'category' => 'apparel',
                'category_label' => 'Luxury Apparel',
                'gender' => 'unisex',
                'price' => 4699,
                'compare_price' => 5499,
                'badge' => 'Essential',
                'featured' => false,
                'bestseller' => false,
                'image' => '/images/luxury-apparel.jpg',
                'gallery' => [
                    '/images/luxury-apparel.jpg',
                ],
                'variants' => ['S', 'M', 'L', 'XL'],
                'short_description' => 'Featherlight warmth knitted in 16-gauge extra-fine merino wool. Designed to layer effortlessly beneath tailored coats or stand alone.',
                'details' => [
                    'Fabric' => '100% Extra-Fine 19.5 Micron Merino Wool',
                    'Construction' => 'Whole-Garment Seamless Knit',
                    'Color' => 'Deep Obsidian Black',
                    'Care' => 'Hand Wash Cold or Dry Clean',
                ],
                'notes' => null,
            ],
        ];
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    public static function filter(?string $category = null, ?string $gender = null, ?string $search = null, ?string $sort = null): array
    {
        $items = self::products();

        if ($category && $category !== 'all') {
            if ($category === 'leather') {
                $items = array_filter($items, fn ($p) => in_array($p['category'], ['wallets', 'bags'], true));
            } else {
                $items = array_filter($items, fn ($p) => $p['category'] === $category);
            }
        }

        if ($gender && $gender !== 'all') {
            $items = array_filter($items, fn ($p) => $p['gender'] === $gender || $p['gender'] === 'unisex');
        }

        if ($search) {
            $needle = mb_strtolower(trim($search));
            $items = array_filter($items, function ($p) use ($needle) {
                return str_contains(mb_strtolower($p['name']), $needle)
                    || str_contains(mb_strtolower($p['subtitle']), $needle)
                    || str_contains(mb_strtolower($p['category_label']), $needle)
                    || str_contains(mb_strtolower($p['short_description']), $needle);
            });
        }

        $items = array_values($items);

        return match ($sort) {
            'price-asc' => self::sortBy($items, 'price', 'asc'),
            'price-desc' => self::sortBy($items, 'price', 'desc'),
            'bestseller' => self::sortBy($items, 'bestseller', 'desc'),
            default => $items,
        };
    }

    private static function sortBy(array $items, string $key, string $direction): array
    {
        usort($items, function ($a, $b) use ($key, $direction) {
            $cmp = $a[$key] <=> $b[$key];
            return $direction === 'desc' ? -$cmp : $cmp;
        });

        return $items;
    }
}
