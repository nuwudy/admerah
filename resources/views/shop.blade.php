@extends('layouts.app')

@section('title', 'Store & Collections — ADMERAH® Luxury Lifestyle')

@section('content')
    <style>
        /* Bulletproof 70/30 Desktop Split + Mobile Bottom Dock */
        .admerah-split-shell {
            display: grid;
            grid-template-columns: minmax(0, 7fr) minmax(330px, 3fr);
            min-height: calc(100vh - 116px);
            align-items: start;
        }
        .admerah-basket-column {
            position: sticky;
            top: 80px;
            height: calc(100vh - 80px);
            display: flex;
            flex-direction: column;
            border-left: 1px solid rgba(212, 175, 55, 0.22);
            background: linear-gradient(180deg, #0e0c0a 0%, #080706 100%);
        }
        .admerah-mobile-dock {
            display: none;
        }
        @media (max-width: 1023px) {
            .admerah-split-shell {
                grid-template-columns: minmax(0, 1fr);
                padding-bottom: 92px;
            }
            .admerah-basket-column {
                display: none;
            }
            .admerah-mobile-dock {
                display: block;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 38;
                max-height: 76px;
                overflow: hidden;
                background: rgba(14, 12, 10, 0.96);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border-top: 1px solid rgba(212, 175, 55, 0.35);
                box-shadow: 0 -14px 40px rgba(0, 0, 0, 0.75);
            }
        }

        /* Swipe-to-Basket Card Mechanics */
        .swipe-card-wrap {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
        }
        .swipe-reveal-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.28) 0%, rgba(184, 142, 47, 0.08) 70%, transparent 100%);
            border: 1px dashed rgba(212, 175, 55, 0.55);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            padding-left: 1.5rem;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .swipe-card-wrap.is-swiping .swipe-reveal-bg {
            opacity: 1;
        }
        .swipe-card-inner {
            position: relative;
            z-index: 2;
            touch-action: pan-y;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
            will-change: transform;
        }
        .swipe-card-wrap.is-swiping .swipe-card-inner {
            transition: none;
        }
        .basket-pulse {
            animation: goldBasketPulse 0.55s ease;
        }
        @keyframes goldBasketPulse {
            0% { box-shadow: inset 0 0 0 0 rgba(212, 175, 55, 0); }
            40% { box-shadow: inset 0 0 36px rgba(212, 175, 55, 0.38); }
            100% { box-shadow: inset 0 0 0 0 rgba(212, 175, 55, 0); }
        }
    </style>

    <div class="admerah-split-shell bg-obsidian-950">
        {{-- ============================================================
             LEFT 70%: VERTICAL FACEBOOK/INSTAGRAM-STYLE STORE FEED
             ============================================================ --}}
        <div class="min-w-0 px-4 sm:px-6 lg:px-10 py-6 sm:py-8 space-y-6">

            {{-- Store Header Banner --}}
            <div class="p-6 sm:p-7 rounded-2xl border border-gold-400/25 bg-obsidian-900 admerah-wave-bg flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-2">
                    <p class="text-[10px] tracking-[0.3em] uppercase text-gold-400">ADMERAH® Boutique Store</p>
                    <h1 class="font-serif text-3xl sm:text-4xl text-ivory-100 leading-tight">
                        @if ($activeGender === 'men')
                            Men’s Collection
                        @elseif ($activeGender === 'women')
                            Women’s Collection
                        @elseif ($activeCategory === 'fragrances')
                            Perfumes & Attars
                        @elseif ($activeCategory === 'wallets')
                            Fine Leather Wallets
                        @elseif ($activeCategory === 'bags')
                            Architectural Leather Bags
                        @elseif ($activeCategory === 'leather')
                            Fine Leather Goods
                        @elseif ($activeCategory === 'apparel')
                            Luxury Apparel
                        @else
                            All Collections
                        @endif
                    </h1>
                    @if ($searchQuery)
                        <p class="text-xs sm:text-sm text-ivory-300">
                            Showing results for <span class="text-gold-300 font-medium">"{{ $searchQuery }}"</span>
                            <a href="{{ route('shop') }}" class="ml-2 text-xs uppercase tracking-wider text-ivory-400 hover:text-gold-300 underline">Clear</a>
                        </p>
                    @else
                        <p class="text-xs sm:text-sm text-ivory-300 max-w-xl">
                            Scroll vertically through our curated pieces. Swipe any product right — or tap <strong>+ Add to Basket</strong> — to drop it directly into your basket.
                        </p>
                    @endif
                </div>
                <div class="inline-flex items-center gap-2 shrink-0 text-[11px] text-gold-200 bg-obsidian-950/80 border border-gold-400/30 px-3.5 py-2 rounded-full">
                    <span>⇢</span>
                    <span class="tracking-wider uppercase">Swipe Right to Basket</span>
                </div>
            </div>

            {{-- Sticky Store Filter Bar (Categories + Gender + Sort) --}}
            <div class="sticky top-20 z-20 -mx-2 px-2 py-3 bg-obsidian-950/92 backdrop-blur-md border-b border-gold-400/15 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    @php
                        $catLinks = [
                            'all' => 'All',
                            'fragrances' => 'Perfumes & Attars',
                            'wallets' => 'Wallets',
                            'bags' => 'Bags',
                            'apparel' => 'Apparel',
                        ];
                    @endphp
                    <div class="flex items-center gap-2 overflow-x-auto pb-0.5">
                        @foreach ($catLinks as $key => $label)
                            <a
                                href="{{ route('shop', array_filter(['category' => $key === 'all' ? null : $key, 'gender' => $activeGender !== 'all' ? $activeGender : null, 'sort' => $activeSort !== 'featured' ? $activeSort : null])) }}"
                                class="px-3.5 py-1.5 rounded-full text-[11px] tracking-[0.16em] uppercase border transition shrink-0 {{ $activeCategory === $key ? 'bg-gold-gradient text-obsidian-950 border-gold-400 font-semibold' : 'border-gold-400/25 text-ivory-300 hover:border-gold-400 hover:text-gold-200' }}"
                            >
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="inline-flex rounded-full border border-gold-400/20 p-0.5 bg-obsidian-900 text-[10px] tracking-[0.16em] uppercase">
                            @foreach (['all' => 'All', 'men' => 'Men', 'women' => 'Women'] as $gKey => $gLabel)
                                <a
                                    href="{{ route('shop', array_filter(['category' => $activeCategory !== 'all' ? $activeCategory : null, 'gender' => $gKey === 'all' ? null : $gKey, 'sort' => $activeSort !== 'featured' ? $activeSort : null])) }}"
                                    class="px-3 py-1 rounded-full transition {{ $activeGender === $gKey ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-400 hover:text-ivory-100' }}"
                                >
                                    {{ $gLabel }}
                                </a>
                            @endforeach
                        </div>

                        <form method="GET" action="{{ route('shop') }}">
                            @if ($activeCategory !== 'all')
                                <input type="hidden" name="category" value="{{ $activeCategory }}">
                            @endif
                            @if ($activeGender !== 'all')
                                <input type="hidden" name="gender" value="{{ $activeGender }}">
                            @endif
                            @if ($searchQuery)
                                <input type="hidden" name="q" value="{{ $searchQuery }}">
                            @endif
                            <select
                                name="sort"
                                onchange="this.form.submit()"
                                class="bg-obsidian-900 border border-gold-400/25 text-ivory-200 text-[11px] tracking-wider uppercase rounded-full px-3 py-1.5 focus:outline-none focus:border-gold-400"
                            >
                                <option value="featured" @selected($activeSort === 'featured')>Featured</option>
                                <option value="bestseller" @selected($activeSort === 'bestseller')>Bestsellers</option>
                                <option value="price-asc" @selected($activeSort === 'price-asc')>Price ↑</option>
                                <option value="price-desc" @selected($activeSort === 'price-desc')>Price ↓</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Vertical FB-Style Product Feed --}}
            @if (count($products) > 0)
                <div id="admerah-product-feed" class="max-w-2xl mx-auto space-y-7">
                    @foreach ($products as $product)
                        @php
                            $gallery = !empty($product['gallery']) ? $product['gallery'] : [$product['image']];
                            $defaultVariant = $product['variants'][0] ?? 'Standard';
                        @endphp
                        <div
                            class="swipe-card-wrap"
                            data-feed-item
                            data-category="{{ $product['category'] }}"
                            data-gender="{{ $product['gender'] }}"
                            data-slug="{{ $product['slug'] }}"
                            data-name="{{ $product['name'] }}"
                            data-price="{{ $product['price'] }}"
                            data-image="{{ $product['image'] }}"
                            data-category-label="{{ $product['category_label'] }}"
                            data-variant="{{ $defaultVariant }}"
                        >
                            {{-- Golden Reveal Layer Behind Card When Swiping Right --}}
                            <div class="swipe-reveal-bg">
                                <div class="space-y-1">
                                    <p class="font-display text-sm tracking-[0.25em] uppercase text-gold-200">Drop into Basket →</p>
                                    <p class="text-xs text-ivory-200">{{ $product['name'] }} · ₹{{ number_format($product['price']) }}</p>
                                </div>
                            </div>

                            {{-- Foreground Feed Card --}}
                            <article class="swipe-card-inner card-luxury rounded-2xl overflow-hidden">
                                {{-- Social-Style Header --}}
                                <div class="px-5 py-3.5 flex items-center justify-between border-b border-gold-400/12 bg-obsidian-900/70">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-full bg-gold-400/15 border border-gold-400/40 flex items-center justify-center text-gold-300 font-display text-xs shrink-0">A</div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-medium text-ivory-100 truncate">{{ $product['category_label'] }}</p>
                                            <p class="text-[10px] tracking-[0.18em] uppercase text-ivory-400">ADMERAH® · {{ ucfirst($product['gender']) }}</p>
                                        </div>
                                    </div>
                                    @if (!empty($product['badge']))
                                        <span class="bg-gold-400/15 border border-gold-400/40 text-gold-200 text-[10px] tracking-[0.16em] uppercase px-2.5 py-1 rounded-full shrink-0">
                                            {{ $product['badge'] }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Main Product Photo --}}
                                <div class="relative bg-obsidian-950 aspect-[4/3] sm:aspect-[16/11] overflow-hidden group">
                                    <img
                                        src="{{ $product['image'] }}"
                                        alt="{{ $product['name'] }}"
                                        data-card-main-img
                                        data-open-quickview="{{ $product['slug'] }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover object-center cursor-pointer group-hover:scale-[1.02] transition-transform duration-500"
                                    >

                                    <button
                                        type="button"
                                        data-open-quickview="{{ $product['slug'] }}"
                                        class="absolute bottom-3 right-3 bg-obsidian-950/80 hover:bg-obsidian-900 backdrop-blur-md border border-gold-400/35 text-gold-200 text-[10px] tracking-[0.18em] uppercase px-3 py-1.5 rounded-full cursor-pointer transition"
                                    >
                                        Inspect Details ↗
                                    </button>
                                </div>

                                {{-- Image Variations Strip --}}
                                @if (count($gallery) > 1)
                                    <div class="px-5 pt-3 flex items-center gap-2 overflow-x-auto">
                                        <span class="text-[10px] tracking-[0.18em] uppercase text-ivory-400 mr-1 shrink-0">Views:</span>
                                        @foreach ($gallery as $gIdx => $gImg)
                                            <button
                                                type="button"
                                                data-card-variation="{{ $gImg }}"
                                                class="w-11 h-11 rounded-lg overflow-hidden border-2 shrink-0 cursor-pointer transition {{ $gIdx === 0 ? 'border-gold-400' : 'border-gold-400/20 opacity-70 hover:opacity-100' }}"
                                            >
                                                <img src="{{ $gImg }}" alt="{{ $product['name'] }} variation {{ $gIdx + 1 }}" class="w-full h-full object-cover">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Card Body --}}
                                <div class="p-5 space-y-4">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <h2 class="font-serif text-2xl sm:text-3xl text-ivory-100 leading-snug">
                                                <button type="button" data-open-quickview="{{ $product['slug'] }}" class="text-left hover:text-gold-200 transition cursor-pointer">
                                                    {{ $product['name'] }}
                                                </button>
                                            </h2>
                                            <p class="text-xs text-gold-300/90 mt-0.5">{{ $product['subtitle'] }}</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="font-serif text-2xl sm:text-3xl text-gold-300 font-semibold">₹{{ number_format($product['price']) }}</p>
                                            @if (!empty($product['compare_price']) && $product['compare_price'] > $product['price'])
                                                <p class="text-xs text-ivory-400 line-through">₹{{ number_format($product['compare_price']) }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="text-sm text-ivory-300/90 leading-relaxed">
                                        {{ $product['short_description'] }}
                                    </p>

                                    @if (!empty($product['variants']))
                                        <div class="flex flex-wrap items-center gap-2" data-card-variants>
                                            @foreach ($product['variants'] as $vIdx => $variant)
                                                <button
                                                    type="button"
                                                    data-card-variant-btn="{{ $variant }}"
                                                    class="px-3 py-1 rounded-full text-[11px] tracking-wider border transition cursor-pointer {{ $vIdx === 0 ? 'border-gold-400 bg-gold-400/15 text-gold-200' : 'border-gold-400/20 text-ivory-300 hover:border-gold-400/50' }}"
                                                >
                                                    {{ $variant }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="pt-3 border-t border-gold-400/15 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 text-[11px] text-ivory-400">
                                            <span class="inline-flex items-center gap-1.5 text-gold-300/90">
                                                <span>⇢</span>
                                                <span>Swipe right to basket</span>
                                            </span>
                                            <span>•</span>
                                            <a href="{{ route('product.show', $product['slug']) }}" class="hover:text-gold-300 underline underline-offset-4">Full Page</a>
                                        </div>

                                        <button
                                            type="button"
                                            data-feed-add-btn
                                            class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-5 py-2.5 rounded-lg shadow-lg cursor-pointer"
                                        >
                                            + Add to Basket
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="max-w-2xl mx-auto py-20 text-center space-y-4 rounded-2xl bg-obsidian-900 border border-gold-400/20">
                    <p class="font-serif text-3xl text-ivory-200">No creations matched your selection</p>
                    <p class="text-sm text-ivory-400">Try clearing your filters or exploring all ADMERAH collections.</p>
                    <a href="{{ route('shop') }}" class="inline-block mt-2 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-7 py-3.5 rounded-lg">
                        View All Creations
                    </a>
                </div>
            @endif
        </div>

        {{-- ============================================================
             RIGHT 30% (DESKTOP): PERSISTENT LIVE BASKET PANEL
             ============================================================ --}}
        <aside id="live-basket-panel" class="admerah-basket-column">
            <div class="px-6 py-5 border-b border-gold-400/20 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-display text-lg tracking-[0.22em] text-gold-gradient">YOUR BASKET</h2>
                        <span data-bag-count class="min-w-[20px] h-[20px] px-1.5 rounded-full bg-gold-gradient text-obsidian-950 text-[10px] font-bold flex items-center justify-center">0</span>
                    </div>
                    <p id="live-basket-shipping" class="text-[11px] text-ivory-400 mt-1">Swipe any product right to drop it here</p>
                </div>
                <button type="button" id="live-basket-clear" class="hidden text-[10px] tracking-[0.18em] uppercase text-ivory-400 hover:text-gold-300 cursor-pointer">
                    Clear
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-5 py-3">
                <div id="live-basket-items" class="divide-y divide-gold-400/15"></div>

                <div id="live-basket-empty" class="h-full flex flex-col items-center justify-center text-center py-14 px-4 space-y-4">
                    <div class="w-16 h-16 rounded-full border border-dashed border-gold-400/40 bg-obsidian-900/80 flex items-center justify-center text-gold-300 text-xl">
                        →
                    </div>
                    <div class="space-y-1.5">
                        <p class="font-serif text-2xl text-ivory-200">Your Basket is Ready</p>
                        <p class="text-xs text-ivory-400 leading-relaxed max-w-xs">
                            Swipe any product card on the left toward this basket, or click <strong>+ Add to Basket</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <div id="live-basket-footer" class="hidden px-6 py-5 border-t border-gold-400/20 bg-obsidian-950/95 space-y-3.5">
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between text-ivory-300">
                        <span>Subtotal</span>
                        <span id="live-basket-subtotal" class="font-medium text-ivory-100">₹0</span>
                    </div>
                    <div class="flex justify-between text-ivory-400">
                        <span>Pan-India Shipping</span>
                        <span id="live-basket-ship-cost">₹99</span>
                    </div>
                </div>
                <div class="pt-2.5 border-t border-gold-400/15 flex items-baseline justify-between">
                    <span class="text-xs tracking-[0.2em] uppercase text-ivory-200 font-semibold">Total</span>
                    <span id="live-basket-total" class="font-serif text-3xl text-gold-300 font-semibold">₹0</span>
                </div>
                <a href="{{ route('checkout') }}" class="block text-center w-full bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase py-3.5 rounded-lg shadow-xl">
                    Proceed to Checkout →
                </a>
                <p class="text-[10px] text-center text-ivory-400 tracking-wider uppercase">Secured by Razorpay · UPI · Cards · NetBanking</p>
            </div>
        </aside>
    </div>

    {{-- ============================================================
         MOBILE OPTION A: PERSISTENT BOTTOM LIVE BASKET DOCK
         ============================================================ --}}
    <div id="mobile-basket-dock" class="admerah-mobile-dock px-4 py-3">
        <div class="max-w-xl mx-auto flex items-center justify-between gap-3">
            <button type="button" data-open-bag class="flex items-center gap-3 min-w-0 flex-1 text-left cursor-pointer">
                <div id="mobile-dock-thumbs" class="flex items-center -space-x-2 shrink-0">
                    <div class="w-10 h-10 rounded-lg border border-gold-400/35 bg-obsidian-900 flex items-center justify-center text-gold-300 text-sm">🛍</div>
                </div>
                <div class="min-w-0">
                    <p id="mobile-dock-title" class="text-xs font-semibold tracking-wider uppercase text-gold-200 truncate">Your Basket (0)</p>
                    <p id="mobile-dock-sub" class="text-[11px] text-ivory-400 truncate">Swipe right on any product to add</p>
                </div>
            </button>

            <a id="mobile-dock-cta" href="{{ route('checkout') }}" class="hidden bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.18em] uppercase px-4 py-2.5 rounded-lg shrink-0">
                Checkout
            </a>
            <button id="mobile-dock-open-btn" type="button" data-open-bag class="border border-gold-400/40 text-gold-200 text-[11px] tracking-[0.16em] uppercase px-3.5 py-2 rounded-lg shrink-0 cursor-pointer">
                View
            </button>
        </div>
    </div>

    {{-- ============================================================
         INDIVIDUAL PRODUCT QUICK-VIEW MODAL (WITH IMAGE VARIATIONS)
         ============================================================ --}}
    <div id="product-quickview-modal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
        <div class="relative w-full max-w-4xl bg-obsidian-900 border border-gold-400/35 rounded-2xl overflow-hidden shadow-2xl my-auto">
            <button type="button" id="qv-close" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-obsidian-950/85 border border-gold-400/35 text-ivory-200 hover:text-gold-300 flex items-center justify-center cursor-pointer" aria-label="Close">✕</button>

            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="bg-obsidian-950 p-5 flex flex-col justify-between gap-4">
                    <div class="aspect-square rounded-xl overflow-hidden border border-gold-400/20 bg-obsidian-900">
                        <img id="qv-main-img" src="" alt="" class="w-full h-full object-cover">
                    </div>
                    <div id="qv-thumbs" class="flex items-center gap-2.5 overflow-x-auto pb-1"></div>
                </div>

                <div class="p-6 sm:p-8 flex flex-col justify-between gap-5 max-h-[85vh] overflow-y-auto">
                    <div class="space-y-4">
                        <div>
                            <p id="qv-category" class="text-[10px] tracking-[0.25em] uppercase text-gold-400"></p>
                            <h3 id="qv-name" class="mt-1 font-serif text-3xl text-ivory-100 leading-tight"></h3>
                            <p id="qv-subtitle" class="text-xs text-ivory-400 mt-1"></p>
                        </div>

                        <div class="flex items-baseline gap-3">
                            <span id="qv-price" class="font-serif text-3xl text-gold-300 font-semibold"></span>
                            <span id="qv-compare" class="text-sm text-ivory-400 line-through"></span>
                        </div>

                        <p id="qv-description" class="text-sm text-ivory-300 leading-relaxed"></p>

                        <div class="space-y-2">
                            <p class="text-[11px] tracking-[0.2em] uppercase text-gold-300">Select Option</p>
                            <div id="qv-variants" class="flex flex-wrap gap-2"></div>
                        </div>

                        <div id="qv-notes-wrap" class="hidden p-4 rounded-xl bg-obsidian-950 border border-gold-400/20 space-y-2">
                            <p class="text-[10px] tracking-[0.22em] uppercase text-gold-300 font-semibold">Fragrance Notes</p>
                            <div id="qv-notes" class="space-y-1 text-xs text-ivory-300"></div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gold-400/15 space-y-3">
                        <button type="button" id="qv-add-btn" class="w-full bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase py-3.5 rounded-lg shadow-xl cursor-pointer">
                            Add to Basket
                        </button>
                        <a id="qv-full-link" href="#" class="block text-center text-xs tracking-[0.18em] uppercase text-ivory-400 hover:text-gold-300 transition">
                            Open Full Product Page →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.ADMERAH_PRODUCTS = @json($allProducts);

        (function () {
            if (window.__ADMERAH_STORE_FEED_BOUND) return;
            window.__ADMERAH_STORE_FEED_BOUND = true;

            const STORAGE_KEY = 'admerah_bag_v1';
            const formatINR = (n) => '₹' + Number(n || 0).toLocaleString('en-IN');

            const loadItems = () => {
                try {
                    const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
                    return Array.isArray(parsed) ? parsed : [];
                } catch {
                    return [];
                }
            };

            const saveItems = (items) => {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
                } catch {}
                if (window.Admerah) {
                    window.Admerah.items = items;
                }
            };

            const showToast = (msg) => {
                const toast = document.getElementById('admerah-toast');
                const text = document.getElementById('admerah-toast-text');
                if (!toast || !text) return;
                text.textContent = msg;
                toast.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                clearTimeout(window.__admerahToastTimer);
                window.__admerahToastTimer = setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                }, 2600);
            };

            const renderItemRow = (item, idx, compact) => `
                <div class="flex gap-3 ${compact ? 'py-3' : 'py-4'} border-b border-gold-400/15">
                    <a href="/product/${item.slug}" style="width:${compact ? 56 : 72}px;height:${compact ? 64 : 84}px;flex-shrink:0;" class="overflow-hidden rounded-lg border border-gold-400/25 bg-obsidian-800 block">
                        <img src="${item.image}" alt="${item.name}" style="width:100%;height:100%;object-fit:cover;display:block;" />
                    </a>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <a href="/product/${item.slug}" class="font-serif ${compact ? 'text-sm' : 'text-base'} text-ivory-100 hover:text-gold-300 transition truncate">${item.name}</a>
                            <button type="button" data-store-remove="${idx}" class="text-ivory-400 hover:text-gold-300 text-xs cursor-pointer" aria-label="Remove">✕</button>
                        </div>
                        <p class="text-[11px] text-ivory-400 truncate mt-0.5">${item.variant || 'Standard'}</p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="inline-flex items-center border border-gold-400/25 rounded">
                                <button type="button" data-store-dec="${idx}" class="px-2 py-0.5 text-xs text-ivory-200 hover:text-gold-300 cursor-pointer">−</button>
                                <span class="px-2 py-0.5 text-xs text-ivory-100">${item.qty}</span>
                                <button type="button" data-store-inc="${idx}" class="px-2 py-0.5 text-xs text-ivory-200 hover:text-gold-300 cursor-pointer">+</button>
                            </div>
                            <span class="text-sm font-medium text-gold-300">${formatINR(item.price * item.qty)}</span>
                        </div>
                    </div>
                </div>`;

            const renderAllBaskets = () => {
                const items = loadItems();
                const count = items.reduce((s, i) => s + Number(i.qty || 1), 0);
                const sub = items.reduce((s, i) => s + Number(i.price || 0) * Number(i.qty || 1), 0);
                const shipping = sub === 0 ? 0 : sub >= 1999 ? 0 : 99;
                const total = sub + shipping;

                // Header & panel badges
                document.querySelectorAll('[data-bag-count]').forEach((el) => {
                    el.textContent = count;
                    if (el.closest('#main-navbar')) {
                        el.classList.toggle('opacity-0', count === 0);
                    }
                });

                // Desktop 30% Sticky Right Basket
                const liveItems = document.getElementById('live-basket-items');
                const liveEmpty = document.getElementById('live-basket-empty');
                const liveFooter = document.getElementById('live-basket-footer');
                const liveClear = document.getElementById('live-basket-clear');
                const liveShipping = document.getElementById('live-basket-shipping');

                if (liveItems && liveEmpty && liveFooter) {
                    if (!items.length) {
                        liveItems.innerHTML = '';
                        liveEmpty.classList.remove('hidden');
                        liveFooter.classList.add('hidden');
                        if (liveClear) liveClear.classList.add('hidden');
                        if (liveShipping) liveShipping.textContent = 'Swipe any product right to drop it here';
                    } else {
                        liveEmpty.classList.add('hidden');
                        liveFooter.classList.remove('hidden');
                        if (liveClear) liveClear.classList.remove('hidden');
                        if (liveShipping) {
                            liveShipping.innerHTML = sub >= 1999
                                ? '<span class="text-gold-300">✦ Free Express Delivery unlocked</span>'
                                : `Add ${formatINR(1999 - sub)} more for free shipping`;
                        }
                        liveItems.innerHTML = items.map((it, idx) => renderItemRow(it, idx, true)).join('');
                        const elSub = document.getElementById('live-basket-subtotal');
                        const elShip = document.getElementById('live-basket-ship-cost');
                        const elTot = document.getElementById('live-basket-total');
                        if (elSub) elSub.textContent = formatINR(sub);
                        if (elShip) elShip.textContent = shipping === 0 ? 'Free (₹0)' : formatINR(shipping);
                        if (elTot) elTot.textContent = formatINR(total);
                    }
                }

                // Slide-over Bag Drawer (for mobile dock tap)
                const drawerItems = document.getElementById('bag-items');
                const drawerEmpty = document.getElementById('bag-empty');
                const drawerFooter = document.getElementById('bag-footer');
                const drawerSubtotal = document.getElementById('bag-subtotal');
                if (drawerItems && drawerEmpty && drawerFooter) {
                    if (!items.length) {
                        drawerItems.innerHTML = '';
                        drawerEmpty.classList.remove('hidden');
                        drawerFooter.classList.add('hidden');
                    } else {
                        drawerEmpty.classList.add('hidden');
                        drawerFooter.classList.remove('hidden');
                        if (drawerSubtotal) drawerSubtotal.textContent = formatINR(sub);
                        drawerItems.innerHTML = items.map((it, idx) => renderItemRow(it, idx, false)).join('');
                    }
                }

                // Mobile Bottom Live Basket Dock
                const dockThumbs = document.getElementById('mobile-dock-thumbs');
                const dockTitle = document.getElementById('mobile-dock-title');
                const dockSub = document.getElementById('mobile-dock-sub');
                const dockCta = document.getElementById('mobile-dock-cta');
                const dockOpenBtn = document.getElementById('mobile-dock-open-btn');

                if (dockThumbs && dockTitle && dockSub) {
                    if (!items.length) {
                        dockThumbs.innerHTML = '<div style="width:40px;height:40px;flex-shrink:0;" class="rounded-lg border border-gold-400/35 bg-obsidian-900 flex items-center justify-center text-gold-300 text-sm">🛍</div>';
                        dockTitle.textContent = 'Your Basket (0)';
                        dockSub.textContent = 'Swipe right on any product to add';
                        if (dockCta) dockCta.classList.add('hidden');
                        if (dockOpenBtn) dockOpenBtn.classList.remove('hidden');
                    } else {
                        dockThumbs.innerHTML = items.slice(0, 3).map((it) =>
                            `<img src="${it.image}" alt="${it.name}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;flex-shrink:0;border:2px solid #080706;" class="bg-obsidian-900">`
                        ).join('');
                        dockTitle.textContent = `${count} ${count === 1 ? 'Item' : 'Items'} · ${formatINR(total)}`;
                        dockSub.textContent = 'Tap to view items or checkout';
                        if (dockCta) dockCta.classList.remove('hidden');
                        if (dockOpenBtn) dockOpenBtn.classList.add('hidden');
                    }
                }
            };

            const addToBasket = (product) => {
                const items = loadItems();
                const variant = product.variant || 'Standard';
                const existing = items.find((i) => i.slug === product.slug && (i.variant || 'Standard') === variant);
                if (existing) {
                    existing.qty = Number(existing.qty || 1) + Number(product.qty || 1);
                } else {
                    items.push({
                        slug: product.slug,
                        name: product.name,
                        price: Number(product.price),
                        image: product.image,
                        category: product.category || '',
                        variant,
                        qty: Number(product.qty || 1),
                    });
                }
                saveItems(items);
                renderAllBaskets();

                const panel = document.getElementById('live-basket-panel');
                if (panel) {
                    panel.classList.remove('basket-pulse');
                    void panel.offsetWidth;
                    panel.classList.add('basket-pulse');
                }
                showToast(`Added "${product.name}" to your basket`);
            };

            // Quick-View Modal state
            let qvProduct = null;
            let qvVariant = 'Standard';
            const qvModal = document.getElementById('product-quickview-modal');

            const openQV = (slug) => {
                const p = (window.ADMERAH_PRODUCTS || []).find((x) => x.slug === slug);
                if (!p || !qvModal) return;
                qvProduct = p;
                qvVariant = (p.variants && p.variants[0]) || 'Standard';

                document.getElementById('qv-main-img').src = p.image;
                document.getElementById('qv-main-img').alt = p.name;
                document.getElementById('qv-category').textContent = `${p.category_label} · ${p.gender}`;
                document.getElementById('qv-name').textContent = p.name;
                document.getElementById('qv-subtitle').textContent = p.subtitle || '';
                document.getElementById('qv-price').textContent = formatINR(p.price);
                document.getElementById('qv-compare').textContent = p.compare_price && p.compare_price > p.price ? formatINR(p.compare_price) : '';
                document.getElementById('qv-description').textContent = p.short_description || '';
                document.getElementById('qv-full-link').href = `/product/${p.slug}`;

                const gallery = p.gallery && p.gallery.length ? p.gallery : [p.image];
                document.getElementById('qv-thumbs').innerHTML = gallery.map((img, i) => `
                    <button type="button" data-qv-thumb="${img}" class="w-16 h-16 rounded-lg overflow-hidden border-2 shrink-0 cursor-pointer ${i === 0 ? 'border-gold-400' : 'border-gold-400/20 opacity-75'}">
                        <img src="${img}" alt="" class="w-full h-full object-cover">
                    </button>`).join('');

                const variants = p.variants && p.variants.length ? p.variants : ['Standard'];
                document.getElementById('qv-variants').innerHTML = variants.map((v, i) => `
                    <button type="button" data-qv-variant="${v}" class="px-3.5 py-1.5 rounded-full text-xs border cursor-pointer transition ${i === 0 ? 'border-gold-400 bg-gold-400/15 text-gold-200' : 'border-gold-400/20 text-ivory-300'}">${v}</button>`).join('');

                const notesWrap = document.getElementById('qv-notes-wrap');
                const notesEl = document.getElementById('qv-notes');
                if (p.notes && Object.keys(p.notes).length) {
                    notesWrap.classList.remove('hidden');
                    notesEl.innerHTML = Object.entries(p.notes).map(([k, v]) => `<p><strong class="text-gold-200">${k}:</strong> ${v}</p>`).join('');
                } else {
                    notesWrap.classList.add('hidden');
                }

                qvModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            };

            const closeQV = () => {
                if (!qvModal) return;
                qvModal.classList.add('hidden');
                document.body.style.overflow = '';
            };

            // Delegated click handlers
            document.addEventListener('click', (e) => {
                // + Add to Basket button on feed card
                const feedAdd = e.target.closest('[data-feed-add-btn]');
                if (feedAdd) {
                    e.preventDefault();
                    const wrap = feedAdd.closest('.swipe-card-wrap');
                    if (wrap) {
                        addToBasket({
                            slug: wrap.dataset.slug,
                            name: wrap.dataset.name,
                            price: wrap.dataset.price,
                            image: wrap.dataset.image,
                            category: wrap.dataset.categoryLabel,
                            variant: wrap.dataset.variant || 'Standard',
                            qty: 1,
                        });
                    }
                    return;
                }

                // Variant pill inside feed card
                const cardVar = e.target.closest('[data-card-variant-btn]');
                if (cardVar) {
                    const wrap = cardVar.closest('.swipe-card-wrap');
                    if (wrap) {
                        wrap.dataset.variant = cardVar.dataset.cardVariantBtn;
                        wrap.querySelectorAll('[data-card-variant-btn]').forEach((b) => {
                            const active = b === cardVar;
                            b.classList.toggle('border-gold-400', active);
                            b.classList.toggle('bg-gold-400/15', active);
                            b.classList.toggle('text-gold-200', active);
                            b.classList.toggle('border-gold-400/20', !active);
                            b.classList.toggle('text-ivory-300', !active);
                        });
                    }
                    return;
                }

                // Image variation thumbnail inside feed card
                const varImg = e.target.closest('[data-card-variation]');
                if (varImg) {
                    const wrap = varImg.closest('.swipe-card-wrap');
                    if (wrap) {
                        const mainImg = wrap.querySelector('[data-card-main-img]');
                        if (mainImg) mainImg.src = varImg.dataset.cardVariation;
                        wrap.dataset.image = varImg.dataset.cardVariation;
                        wrap.querySelectorAll('[data-card-variation]').forEach((b) => {
                            const active = b === varImg;
                            b.classList.toggle('border-gold-400', active);
                            b.classList.toggle('border-gold-400/20', !active);
                            b.classList.toggle('opacity-70', !active);
                        });
                    }
                    return;
                }

                // Basket quantity / remove / clear
                const inc = e.target.closest('[data-store-inc]');
                if (inc) {
                    const items = loadItems();
                    const idx = Number(inc.dataset.storeInc);
                    if (items[idx]) { items[idx].qty++; saveItems(items); renderAllBaskets(); }
                    return;
                }
                const dec = e.target.closest('[data-store-dec]');
                if (dec) {
                    const items = loadItems();
                    const idx = Number(dec.dataset.storeDec);
                    if (items[idx]) {
                        items[idx].qty--;
                        if (items[idx].qty <= 0) items.splice(idx, 1);
                        saveItems(items); renderAllBaskets();
                    }
                    return;
                }
                const rem = e.target.closest('[data-store-remove]');
                if (rem) {
                    const items = loadItems();
                    items.splice(Number(rem.dataset.storeRemove), 1);
                    saveItems(items); renderAllBaskets();
                    return;
                }
                if (e.target.id === 'live-basket-clear') {
                    saveItems([]); renderAllBaskets();
                    showToast('Basket cleared');
                    return;
                }

                // Quick-View modal triggers & actions
                const qvOpen = e.target.closest('[data-open-quickview]');
                if (qvOpen) {
                    e.preventDefault();
                    openQV(qvOpen.dataset.openQuickview);
                    return;
                }
                if (e.target.id === 'qv-close' || e.target === qvModal) {
                    closeQV();
                    return;
                }
                const qvThumb = e.target.closest('[data-qv-thumb]');
                if (qvThumb) {
                    document.getElementById('qv-main-img').src = qvThumb.dataset.qvThumb;
                    document.querySelectorAll('[data-qv-thumb]').forEach((t) => {
                        t.classList.toggle('border-gold-400', t === qvThumb);
                        t.classList.toggle('border-gold-400/20', t !== qvThumb);
                        t.classList.toggle('opacity-75', t !== qvThumb);
                    });
                    return;
                }
                const qvVar = e.target.closest('[data-qv-variant]');
                if (qvVar) {
                    qvVariant = qvVar.dataset.qvVariant;
                    document.querySelectorAll('[data-qv-variant]').forEach((b) => {
                        const active = b === qvVar;
                        b.classList.toggle('border-gold-400', active);
                        b.classList.toggle('bg-gold-400/15', active);
                        b.classList.toggle('text-gold-200', active);
                        b.classList.toggle('border-gold-400/20', !active);
                        b.classList.toggle('text-ivory-300', !active);
                    });
                    return;
                }
                if (e.target.id === 'qv-add-btn' && qvProduct) {
                    addToBasket({
                        slug: qvProduct.slug,
                        name: qvProduct.name,
                        price: qvProduct.price,
                        image: document.getElementById('qv-main-img').src || qvProduct.image,
                        category: qvProduct.category_label,
                        variant: qvVariant,
                        qty: 1,
                    });
                    closeQV();
                }
            });

            // Swipe-Right-to-Basket (Touch + Mouse Drag)
            document.querySelectorAll('.swipe-card-wrap').forEach((wrap) => {
                const card = wrap.querySelector('.swipe-card-inner');
                if (!card) return;
                let startX = 0, startY = 0, dx = 0, tracking = false, horizontal = false;

                const onStart = (x, y, target) => {
                    if (target.closest('button, a, input, select')) return;
                    startX = x; startY = y; dx = 0; tracking = true; horizontal = false;
                };
                const onMove = (x, y, ev) => {
                    if (!tracking) return;
                    const mx = x - startX, my = y - startY;
                    if (!horizontal) {
                        if (Math.abs(my) > 14 && Math.abs(my) > Math.abs(mx)) { tracking = false; return; }
                        if (mx > 16 && Math.abs(mx) > Math.abs(my)) { horizontal = true; wrap.classList.add('is-swiping'); }
                    }
                    if (horizontal) {
                        if (ev && ev.cancelable) ev.preventDefault();
                        dx = Math.max(0, Math.min(mx, 170));
                        card.style.transform = `translateX(${dx}px)`;
                    }
                };
                const onEnd = () => {
                    if (!tracking) return;
                    tracking = false;
                    wrap.classList.remove('is-swiping');
                    if (horizontal && dx >= 75) {
                        card.style.transform = 'translateX(120px)';
                        setTimeout(() => { card.style.transform = ''; }, 180);
                        addToBasket({
                            slug: wrap.dataset.slug,
                            name: wrap.dataset.name,
                            price: wrap.dataset.price,
                            image: wrap.dataset.image,
                            category: wrap.dataset.categoryLabel,
                            variant: wrap.dataset.variant || 'Standard',
                            qty: 1,
                        });
                    } else {
                        card.style.transform = '';
                    }
                };

                card.addEventListener('touchstart', (ev) => onStart(ev.touches[0].clientX, ev.touches[0].clientY, ev.target), { passive: true });
                card.addEventListener('touchmove', (ev) => onMove(ev.touches[0].clientX, ev.touches[0].clientY, ev), { passive: false });
                card.addEventListener('touchend', onEnd);
                card.addEventListener('touchcancel', onEnd);
                card.addEventListener('mousedown', (ev) => { if (ev.button === 0) onStart(ev.clientX, ev.clientY, ev.target); });
                window.addEventListener('mousemove', (ev) => onMove(ev.clientX, ev.clientY, ev));
                window.addEventListener('mouseup', onEnd);
            });

            // Initial render on page load
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', renderAllBaskets);
            } else {
                renderAllBaskets();
            }
        })();
    </script>
@endsection
