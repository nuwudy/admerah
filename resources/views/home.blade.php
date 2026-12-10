@extends('layouts.app')

@section('title', 'ADMERAH® — Luxury Perfumes, Fine Leather & Tailored Apparel')

@section('content')
    {{-- 1. Cinematic Obsidian & Gold Hero --}}
    <section class="relative min-h-[88vh] flex items-center overflow-hidden bg-obsidian-950">
        <div class="absolute inset-0">
            <img
                src="/images/hero-campaign.jpg"
                alt="ADMERAH Luxury Perfumes, Leather Goods & Apparel"
                class="w-full h-full object-cover object-center opacity-60 scale-[1.01]"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-obsidian-950 via-obsidian-950/80 to-obsidian-950/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-obsidian-950 via-transparent to-obsidian-950/40"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 w-full">
            <div class="max-w-2xl space-y-7">
                <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full border border-gold-400/35 bg-obsidian-950/70 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span>
                    <span class="text-[11px] tracking-[0.28em] uppercase text-gold-200">For Men & Women · Autumn / Winter Maison</span>
                </div>

                <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-normal leading-[1.06] text-ivory-100">
                    The Art of <br>
                    <span class="italic text-gold-gradient">Obsidian & Gold</span> Living.
                </h1>

                <p class="text-base sm:text-lg text-ivory-200/85 leading-relaxed max-w-xl font-light">
                    From rare alcohol-free attars and haute parfumerie to hand-stitched full-grain leather wallets, architectural bags, and sculpted cashmere apparel — ADMERAH® defines modern heritage luxury.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('shop') }}" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase px-8 py-4 rounded transition shadow-2xl">
                        Explore All Collections
                    </a>
                    <a href="{{ route('product.show', 'ultimate-discovery-pack') }}" class="border border-gold-400/50 hover:border-gold-300 bg-obsidian-950/60 hover:bg-gold-400/10 text-gold-200 text-xs tracking-[0.22em] uppercase px-7 py-4 rounded transition">
                        Discovery Pack · ₹786
                    </a>
                </div>

                <div class="pt-8 grid grid-cols-3 gap-6 max-w-lg border-t border-gold-400/20">
                    <div>
                        <p class="font-serif text-2xl text-gold-300">100%</p>
                        <p class="text-[11px] tracking-wider uppercase text-ivory-400 mt-0.5">Pure Attar & Full-Grain</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl text-gold-300">Men & Women</p>
                        <p class="text-[11px] tracking-wider uppercase text-ivory-400 mt-0.5">Tailored Editions</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl text-gold-300">Bespoke</p>
                        <p class="text-[11px] tracking-wider uppercase text-ivory-400 mt-0.5">Gold Crest Packaging</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Four Pillars of the House --}}
    <section class="py-24 bg-obsidian-950 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 reveal-fade">
                <div>
                    <p class="text-xs tracking-[0.3em] uppercase text-gold-400">The Four Pillars</p>
                    <h2 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Curated Worlds of ADMERAH</h2>
                </div>
                <p class="text-sm text-ivory-300 max-w-md leading-relaxed">
                    Every creation is conceived to elevate daily rituals — unified by deep obsidian tones, burnished gold detailing, and uncompromising materials.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($categories as $cat)
                    <a href="{{ route('shop', ['category' => $cat['slug']]) }}" class="group relative rounded-lg overflow-hidden border border-gold-400/20 hover:border-gold-400/60 transition-all duration-500 aspect-[3/4] flex items-end reveal-fade">
                        <img
                            src="{{ $cat['image'] }}"
                            alt="{{ $cat['name'] }}"
                            loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-108 transition-transform duration-700"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-obsidian-950 via-obsidian-950/55 to-transparent"></div>
                        <div class="relative p-6 w-full">
                            <p class="text-[10px] tracking-[0.25em] uppercase text-gold-300">{{ $cat['tagline'] }}</p>
                            <h3 class="mt-1.5 font-serif text-2xl text-ivory-100 group-hover:text-gold-200 transition">{{ $cat['name'] }}</h3>
                            <p class="mt-2 text-xs text-ivory-300/85 line-clamp-2 leading-relaxed">{{ $cat['description'] }}</p>
                            <span class="inline-flex items-center gap-2 mt-4 text-[11px] tracking-[0.2em] uppercase text-gold-300 group-hover:translate-x-1 transition-transform">
                                Discover <span>→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Signature Fragrance Discovery Showcase (Client's Exact Brand Packs) --}}
    <section class="py-24 bg-obsidian-900 border-y border-gold-400/15 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 reveal-fade">
                <p class="text-xs tracking-[0.32em] uppercase text-gold-400">Fragrance Discovery Collection</p>
                <h2 class="mt-2.5 font-serif text-4xl sm:text-5xl text-ivory-100">
                    Find Your <span class="italic text-gold-gradient">Signature Scent</span>
                </h2>
                <p class="mt-4 text-sm text-ivory-300 leading-relaxed">
                    Begin your olfactory journey with our signature alcohol-free attar discovery sets — handcrafted blends presented in collector matte-black & gold foil boxes.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                @foreach ($discoveryPacks as $pack)
                    <div class="card-luxury rounded-xl overflow-hidden flex flex-col reveal-fade">
                        <a href="{{ route('product.show', $pack['slug']) }}" class="block relative aspect-[4/3] bg-obsidian-950 overflow-hidden">
                            <img
                                src="{{ $pack['image'] }}"
                                alt="{{ $pack['name'] }}"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                            >
                            <span class="absolute top-4 left-4 bg-gold-gradient text-obsidian-950 font-bold text-[10px] tracking-[0.18em] uppercase px-3 py-1 rounded-full shadow-lg">
                                {{ $pack['badge'] }}
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-serif text-2xl text-ivory-100">{{ $pack['name'] }}</h3>
                                <p class="text-xs tracking-wider uppercase text-gold-300/90 mt-1">{{ $pack['subtitle'] }}</p>
                                <p class="text-sm text-ivory-300/85 mt-3 leading-relaxed">{{ $pack['short_description'] }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-gold-400/15 flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-serif text-2xl text-gold-300 font-semibold">₹{{ number_format($pack['price']) }}</span>
                                    @if (!empty($pack['compare_price']))
                                        <span class="text-xs text-ivory-400 line-through ml-1.5">₹{{ number_format($pack['compare_price']) }}</span>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    data-add-to-bag
                                    data-slug="{{ $pack['slug'] }}"
                                    data-name="{{ $pack['name'] }}"
                                    data-price="{{ $pack['price'] }}"
                                    data-image="{{ $pack['image'] }}"
                                    data-category="{{ $pack['category_label'] }}"
                                    data-variant="{{ $pack['variants'][0] ?? 'Standard' }}"
                                    class="bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.18em] uppercase px-5 py-2.5 rounded cursor-pointer"
                                >
                                    Add to Bag
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Men & Women Dual Editorial Split --}}
    <section class="py-24 bg-obsidian-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Men's Edit --}}
                <div class="relative rounded-xl overflow-hidden border border-gold-400/25 min-h-[460px] flex items-end group reveal-fade">
                    <img
                        src="/images/leather-wallet.jpg"
                        alt="ADMERAH For Men"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-obsidian-950 via-obsidian-950/65 to-obsidian-950/15"></div>
                    <div class="relative p-8 sm:p-10 space-y-4">
                        <span class="text-[11px] tracking-[0.28em] uppercase text-gold-300">The Gentleman’s Edit</span>
                        <h3 class="font-serif text-4xl text-ivory-100">For Men</h3>
                        <p class="text-sm text-ivory-200/85 max-w-md leading-relaxed">
                            Smoked oud extraits, vegetable-tanned executive satchels, RFID Italian calfskin wallets, and double-faced obsidian cashmere overcoats.
                        </p>
                        <a href="{{ route('shop', ['gender' => 'men']) }}" class="inline-block border border-gold-400/60 hover:bg-gold-gradient hover:text-obsidian-950 text-gold-200 text-xs tracking-[0.22em] uppercase px-7 py-3.5 rounded transition">
                            Shop Men’s Collection
                        </a>
                    </div>
                </div>

                {{-- Women's Edit --}}
                <div class="relative rounded-xl overflow-hidden border border-gold-400/25 min-h-[460px] flex items-end group reveal-fade">
                    <img
                        src="/images/luxury-apparel.jpg"
                        alt="ADMERAH For Women"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-obsidian-950 via-obsidian-950/65 to-obsidian-950/15"></div>
                    <div class="relative p-8 sm:p-10 space-y-4">
                        <span class="text-[11px] tracking-[0.28em] uppercase text-gold-300">The Couture Edit</span>
                        <h3 class="font-serif text-4xl text-ivory-100">For Women</h3>
                        <p class="text-sm text-ivory-200/85 max-w-md leading-relaxed">
                            Velvet damask rose parfums, structured obsidian calfskin totes, champagne-gold cardholders, and fluid mulberry silk evening tailoring.
                        </p>
                        <a href="{{ route('shop', ['gender' => 'women']) }}" class="inline-block border border-gold-400/60 hover:bg-gold-gradient hover:text-obsidian-950 text-gold-200 text-xs tracking-[0.22em] uppercase px-7 py-3.5 rounded transition">
                            Shop Women’s Collection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Featured Creations Grid --}}
    <section class="py-24 bg-obsidian-900/60 border-t border-gold-400/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 reveal-fade">
                <div>
                    <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Signature Creations</p>
                    <h2 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Curated Bestsellers</h2>
                </div>
                <a href="{{ route('shop') }}" class="text-xs tracking-[0.22em] uppercase text-gold-300 hover:text-gold-200 border-b border-gold-400/40 pb-1 self-start sm:self-auto">
                    View Full Catalog ({{ count($allProducts) }}) →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach (array_slice($featured, 0, 8) as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Bespoke Craftsmanship & Crest Atelier Banner --}}
    <section class="py-24 bg-obsidian-950 border-t border-gold-400/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 reveal-fade">
                    <div class="relative rounded-xl overflow-hidden border border-gold-400/30 shadow-2xl">
                        <img src="/images/oud-royale-attar.jpg" alt="ADMERAH Bespoke Crest & Universal Packaging" class="w-full h-auto object-cover">
                    </div>
                </div>
                <div class="lg:col-span-6 space-y-6 reveal-fade">
                    <p class="text-xs tracking-[0.3em] uppercase text-gold-400">The ADMERAH® Standard</p>
                    <h2 class="font-serif text-4xl sm:text-5xl text-ivory-100 leading-tight">
                        Bespoke Finishes, <br><span class="italic text-gold-gradient">Heirloom Craftsmanship</span>
                    </h2>
                    <p class="text-sm sm:text-base text-ivory-300 leading-relaxed">
                        Every ADMERAH piece is finished with our signature arched crest — available in embossed champagne gold, matte obsidian, or clean ivory foil — paired with QR-authenticated provenance and hand-inspected materials.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <div class="p-4 rounded-lg bg-obsidian-900 border border-gold-400/20">
                            <p class="font-serif text-lg text-gold-300">QR Provenance</p>
                            <p class="text-xs text-ivory-400 mt-1">Scan to verify batch notes & leather origin.</p>
                        </div>
                        <div class="p-4 rounded-lg bg-obsidian-900 border border-gold-400/20">
                            <p class="font-serif text-lg text-gold-300">Embossed Finish</p>
                            <p class="text-xs text-ivory-400 mt-1">Textured gold, rose-gold & matte foil crests.</p>
                        </div>
                        <div class="p-4 rounded-lg bg-obsidian-900 border border-gold-400/20">
                            <p class="font-serif text-lg text-gold-300">Gift Ready</p>
                            <p class="text-xs text-ivory-400 mt-1">Velvet-lined obsidian collector boxes.</p>
                        </div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('atelier') }}" class="inline-flex items-center gap-2 border border-gold-400/55 hover:bg-gold-gradient hover:text-obsidian-950 text-gold-200 text-xs tracking-[0.22em] uppercase px-7 py-3.5 rounded transition">
                            Step Inside Our Atelier →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
