<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ADMERAH® — Luxury Perfumes, Fine Leather & Apparel')</title>
    <meta name="description" content="@yield('meta_description', 'ADMERAH — A luxury lifestyle house for men and women crafting artisanal attars, fine perfumes, full-grain leather wallets & bags, and tailored apparel.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian-950 text-ivory-100 antialiased selection:bg-gold-400/30">

    {{-- Top Luxury Announcement Bar --}}
    <div class="bg-obsidian-900 border-b border-gold-400/15 text-[11px] tracking-[0.22em] uppercase text-ivory-200/90 py-2 px-4 text-center">
        <span class="text-gold-300">✦</span>
        Complimentary Express Delivery on Orders Above ₹1,999
        <span class="mx-2 text-gold-400/50">|</span>
        <a href="{{ route('product.show', 'ultimate-discovery-pack') }}" class="text-gold-300 hover:text-gold-200 underline underline-offset-4 transition">
            Ultimate Discovery Pack (9+1 Free) — ₹786
        </a>
        <span class="text-gold-300 ml-1">✦</span>
    </div>

    {{-- Sticky Luxury Header --}}
    <header id="main-navbar" class="sticky top-0 z-40 border-b border-transparent transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                {{-- Mobile Menu Button --}}
                <div class="flex items-center lg:hidden">
                    <button type="button" data-toggle-mobile class="p-2 text-ivory-200 hover:text-gold-300 transition" aria-label="Open menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                </div>

                {{-- Left Navigation (Desktop) --}}
                <nav class="hidden lg:flex items-center gap-8 text-xs tracking-[0.2em] uppercase font-medium">
                    <a href="{{ route('shop', ['category' => 'fragrances']) }}" class="text-ivory-200 hover:text-gold-300 transition {{ request('category') === 'fragrances' ? 'text-gold-300' : '' }}">Fragrances</a>
                    <a href="{{ route('shop', ['category' => 'leather']) }}" class="text-ivory-200 hover:text-gold-300 transition {{ in_array(request('category'), ['leather', 'wallets', 'bags']) ? 'text-gold-300' : '' }}">Leather</a>
                    <a href="{{ route('shop', ['category' => 'apparel']) }}" class="text-ivory-200 hover:text-gold-300 transition {{ request('category') === 'apparel' ? 'text-gold-300' : '' }}">Apparel</a>
                </nav>

                {{-- Brand Emblem & Wordmark --}}
                <a href="{{ route('home') }}" class="flex flex-col items-center group">
                    <div class="flex items-center gap-2.5">
                        {{-- Signature Admerah Flame/Droplet Crest SVG inspired by client packaging --}}
                        <svg class="w-6 h-6 text-gold-400 group-hover:scale-105 transition-transform" viewBox="0 0 36 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 2C18 2 28 11 28 21C28 28.5 23.5 34.5 18 39C12.5 34.5 8 28.5 8 21C8 11 18 2 18 2Z" stroke="url(#goldGrad)" stroke-width="1.4" fill="rgba(212,175,55,0.08)"/>
                            <path d="M18 9C20.5 14 23 16.5 22.5 21.5C22.1 25.2 19.6 27.6 18 29C16.2 26.8 14.5 24.4 15 20.5C15.5 16.8 17.5 14.5 18 9Z" fill="url(#goldGrad)"/>
                            <defs>
                                <linearGradient id="goldGrad" x1="8" y1="2" x2="28" y2="39" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F3DFA2"/>
                                    <stop offset="0.5" stop-color="#D4AF37"/>
                                    <stop offset="1" stop-color="#B88E2F"/>
                                </linearGradient>
                            </defs>
                        </svg>
                        <span class="font-display text-xl sm:text-2xl tracking-[0.3em] text-gold-gradient font-semibold">ADMERAH<sup class="text-[10px] align-super ml-0.5">®</sup></span>
                    </div>
                    <span class="text-[9px] tracking-[0.38em] uppercase text-ivory-300/80 mt-0.5">Maison de Luxe</span>
                </a>

                {{-- Right Navigation & Utilities --}}
                <div class="flex items-center gap-5 lg:gap-7">
                    <nav class="hidden lg:flex items-center gap-8 text-xs tracking-[0.2em] uppercase font-medium">
                        <a href="{{ route('shop', ['gender' => 'men']) }}" class="text-ivory-200 hover:text-gold-300 transition {{ request('gender') === 'men' ? 'text-gold-300' : '' }}">Men</a>
                        <a href="{{ route('shop', ['gender' => 'women']) }}" class="text-ivory-200 hover:text-gold-300 transition {{ request('gender') === 'women' ? 'text-gold-300' : '' }}">Women</a>
                        <a href="{{ route('atelier') }}" class="text-ivory-200 hover:text-gold-300 transition {{ request()->routeIs('atelier') ? 'text-gold-300' : '' }}">Atelier</a>
                    </nav>

                    <div class="flex items-center gap-3 sm:gap-4">
                        <button type="button" data-open-search class="p-2 text-ivory-200 hover:text-gold-300 transition" aria-label="Search">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                        </button>

                        <button type="button" data-open-bag class="relative p-2 text-ivory-200 hover:text-gold-300 transition flex items-center gap-1.5" aria-label="Shopping bag">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                            </svg>
                            <span data-bag-count class="opacity-0 transition-opacity absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-gold-gradient text-obsidian-950 text-[10px] font-bold flex items-center justify-center">0</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu" class="hidden lg:hidden glass-obsidian border-t border-gold-400/20">
            <div class="px-6 py-6 space-y-4 text-xs tracking-[0.22em] uppercase">
                <a href="{{ route('shop') }}" class="block py-2 text-gold-300 border-b border-gold-400/10">Shop All Collections</a>
                <a href="{{ route('shop', ['category' => 'fragrances']) }}" class="block py-2 text-ivory-200 hover:text-gold-300">Perfumes & Attars</a>
                <a href="{{ route('shop', ['category' => 'wallets']) }}" class="block py-2 text-ivory-200 hover:text-gold-300">Leather Wallets</a>
                <a href="{{ route('shop', ['category' => 'bags']) }}" class="block py-2 text-ivory-200 hover:text-gold-300">Leather Bags</a>
                <a href="{{ route('shop', ['category' => 'apparel']) }}" class="block py-2 text-ivory-200 hover:text-gold-300">Luxury Apparel</a>
                <div class="pt-3 border-t border-gold-400/15 flex gap-6">
                    <a href="{{ route('shop', ['gender' => 'men']) }}" class="text-ivory-300 hover:text-gold-300">Men</a>
                    <a href="{{ route('shop', ['gender' => 'women']) }}" class="text-ivory-300 hover:text-gold-300">Women</a>
                    <a href="{{ route('atelier') }}" class="text-ivory-300 hover:text-gold-300">The Atelier</a>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Luxury Footer --}}
    <footer class="bg-obsidian-900 border-t border-gold-400/20 pt-20 pb-12 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-16 border-b border-gold-400/15">
                <div class="lg:col-span-4 space-y-5">
                    <div>
                        <span class="font-display text-2xl tracking-[0.3em] text-gold-gradient font-semibold">ADMERAH®</span>
                        <p class="text-[10px] tracking-[0.35em] uppercase text-ivory-400 mt-1">Attar · Fragrances · Fine Leather · Apparel</p>
                    </div>
                    <p class="text-sm text-ivory-300/85 leading-relaxed max-w-sm">
                        A contemporary luxury house uniting heritage Indian attar mastery, full-grain Italian leathercraft, and sculpted ready-to-wear for discerning men and women.
                    </p>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 pt-2 text-xs tracking-[0.14em] text-gold-300/90">
                        <span>admerah.com</span>
                        <span class="text-gold-400/40">•</span>
                        <a href="mailto:admerahcare@gmail.com" class="hover:text-gold-200 transition">admerahcare@gmail.com</a>
                        <span class="text-gold-400/40">•</span>
                        <a href="tel:+919495249224" class="hover:text-gold-200 transition">+91 94952 49224</a>
                    </div>
                    <p class="text-xs text-ivory-400">Memon Mohalla, Kochi, Kerala, India</p>
                </div>

                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">Collections</h4>
                    <ul class="space-y-2.5 text-sm text-ivory-300">
                        <li><a href="{{ route('shop', ['category' => 'fragrances']) }}" class="hover:text-gold-300 transition">Perfumes & Attars</a></li>
                        <li><a href="{{ route('shop', ['category' => 'wallets']) }}" class="hover:text-gold-300 transition">Leather Wallets</a></li>
                        <li><a href="{{ route('shop', ['category' => 'bags']) }}" class="hover:text-gold-300 transition">Leather Bags</a></li>
                        <li><a href="{{ route('shop', ['category' => 'apparel']) }}" class="hover:text-gold-300 transition">Luxury Apparel</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">The House</h4>
                    <ul class="space-y-2.5 text-sm text-ivory-300">
                        <li><a href="{{ route('atelier') }}" class="hover:text-gold-300 transition">About Us & Atelier</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-gold-300 transition">Contact Us</a></li>
                        <li><a href="{{ route('shop', ['gender' => 'men']) }}" class="hover:text-gold-300 transition">Men’s Edit</a></li>
                        <li><a href="{{ route('shop', ['gender' => 'women']) }}" class="hover:text-gold-300 transition">Women’s Edit</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-gold-300 transition text-ivory-400">Admin Portal</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">Policies</h4>
                    <ul class="space-y-2.5 text-sm text-ivory-300">
                        <li><a href="{{ route('policy.privacy') }}" class="hover:text-gold-300 transition">Privacy Policy</a></li>
                        <li><a href="{{ route('policy.terms') }}" class="hover:text-gold-300 transition">Terms & Conditions</a></li>
                        <li><a href="{{ route('policy.refund') }}" class="hover:text-gold-300 transition">Cancellation & Refunds</a></li>
                        <li><a href="{{ route('policy.shipping') }}" class="hover:text-gold-300 transition">Shipping & Delivery</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2 space-y-4">
                    <h4 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">Private Circle</h4>
                    <p class="text-xs text-ivory-300/85 leading-relaxed">
                        Private invitations to limited oud harvests and leather editions.
                    </p>
                    <form id="newsletter-form" action="{{ route('newsletter.store') }}" method="POST" class="flex flex-col gap-2 pt-1">
                        @csrf
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="Email address"
                            class="w-full bg-obsidian-950/90 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-xs text-ivory-100 placeholder:text-ivory-400/70 rounded"
                        >
                        <button type="submit" class="bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.2em] uppercase px-4 py-2.5 rounded transition cursor-pointer">
                            Join
                        </button>
                    </form>
                    <p id="newsletter-feedback" class="text-[11px] text-ivory-400"></p>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ivory-400">
                <p>© {{ date('Y') }} ADMERAH® Lifestyle House. All rights reserved.</p>
                <div class="flex flex-wrap items-center justify-center gap-3 tracking-wider text-[11px]">
                    <span class="px-2.5 py-1 rounded border border-gold-400/20 text-gold-300">Secured by Razorpay</span>
                    <span>UPI</span>
                    <span>•</span>
                    <span>Visa</span>
                    <span>•</span>
                    <span>Mastercard</span>
                    <span>•</span>
                    <span>RuPay</span>
                    <span>•</span>
                    <span>NetBanking</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Slide-Over Luxury Shopping Bag --}}
    <div id="bag-backdrop" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <aside id="bag-drawer" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-obsidian-900 border-l border-gold-400/25 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
        <div class="px-6 py-5 border-b border-gold-400/20 flex items-center justify-between">
            <div>
                <h2 class="font-display text-lg tracking-[0.22em] text-gold-gradient">YOUR BAG</h2>
                <p id="bag-shipping-note" class="text-[11px] text-ivory-400 mt-0.5">Complimentary express delivery above ₹1,999</p>
            </div>
            <button type="button" data-close-bag class="p-2 text-ivory-300 hover:text-gold-300 transition" aria-label="Close bag">✕</button>
        </div>

        <div class="flex-1 overflow-y-auto px-6">
            <div id="bag-items"></div>
            <div id="bag-empty" class="py-20 text-center space-y-4">
                <div class="w-14 h-14 mx-auto rounded-full border border-gold-400/25 flex items-center justify-center text-gold-300/70">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                </div>
                <p class="font-serif text-xl text-ivory-200">Your shopping bag is empty</p>
                <p class="text-xs text-ivory-400 max-w-xs mx-auto">Explore our signature attar discovery packs, full-grain leather pieces, and tailored apparel.</p>
                <a href="{{ route('shop') }}" data-close-bag class="inline-block mt-2 border border-gold-400/50 text-gold-300 hover:bg-gold-400/10 text-xs tracking-[0.2em] uppercase px-6 py-3 rounded transition">
                    Explore Collections
                </a>
            </div>
        </div>

        <div id="bag-footer" class="hidden px-6 py-5 border-t border-gold-400/20 bg-obsidian-950/90 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs tracking-[0.2em] uppercase text-ivory-300">Subtotal</span>
                <span id="bag-subtotal" class="font-serif text-2xl text-gold-300">₹0</span>
            </div>
            <p class="text-[11px] text-ivory-400">Taxes & luxury gift wrapping included at checkout.</p>
            <a href="{{ route('checkout') }}" class="block text-center w-full bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase py-3.5 rounded transition cursor-pointer">
                Proceed to Secure Checkout
            </a>
        </div>
    </aside>

    {{-- Search Overlay Modal --}}
    <div id="search-modal" class="hidden fixed inset-0 z-50 bg-obsidian-950/90 backdrop-blur-md opacity-0 transition-opacity duration-200 flex items-start justify-center pt-28 px-4">
        <div class="w-full max-w-2xl bg-obsidian-900 border border-gold-400/30 rounded-lg p-6 sm:p-8 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <span class="text-xs tracking-[0.25em] uppercase text-gold-300">Search the House of Admerah</span>
                <button type="button" data-close-search class="text-ivory-300 hover:text-gold-300 text-sm">✕</button>
            </div>
            <form action="{{ route('shop') }}" method="GET" class="flex gap-3">
                <input
                    type="text"
                    name="q"
                    placeholder="Search Oud Royale, Discovery Pack, Leather Wallet, Overcoat..."
                    class="flex-1 bg-obsidian-950 border border-gold-400/30 focus:border-gold-400 focus:outline-none px-4 py-3.5 text-sm text-ivory-100 placeholder:text-ivory-400 rounded"
                >
                <button type="submit" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-6 py-3.5 rounded cursor-pointer">
                    Search
                </button>
            </form>
            <div class="mt-5 flex flex-wrap gap-2 text-[11px] text-ivory-300">
                <span class="text-ivory-400 uppercase tracking-wider mr-1">Popular:</span>
                <a href="{{ route('product.show', 'ultimate-discovery-pack') }}" class="px-3 py-1 rounded-full border border-gold-400/20 hover:border-gold-400/60 hover:text-gold-300 transition">Ultimate Discovery Pack</a>
                <a href="{{ route('shop', ['category' => 'wallets']) }}" class="px-3 py-1 rounded-full border border-gold-400/20 hover:border-gold-400/60 hover:text-gold-300 transition">Leather Wallets</a>
                <a href="{{ route('shop', ['category' => 'bags']) }}" class="px-3 py-1 rounded-full border border-gold-400/20 hover:border-gold-400/60 hover:text-gold-300 transition">Leather Bags</a>
                <a href="{{ route('shop', ['category' => 'apparel']) }}" class="px-3 py-1 rounded-full border border-gold-400/20 hover:border-gold-400/60 hover:text-gold-300 transition">Cashmere & Silk</a>
            </div>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div id="admerah-toast" class="fixed bottom-6 right-6 z-50 opacity-0 translate-y-4 pointer-events-none transition-all duration-300">
        <div class="bg-obsidian-900 border border-gold-400/45 shadow-2xl px-5 py-3.5 rounded flex items-center gap-3">
            <span class="text-gold-400">✦</span>
            <span id="admerah-toast-text" class="text-xs tracking-wide text-ivory-100"></span>
        </div>
    </div>
</body>
</html>
