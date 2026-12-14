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
    </script>
@endsection
