@extends('layouts.app')

@section('title', 'The Atelier — ADMERAH® House of Luxury')

@section('content')
    <section class="relative py-24 lg:py-32 bg-obsidian-900 border-b border-gold-400/15 overflow-hidden admerah-wave-bg">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <p class="text-xs tracking-[0.34em] uppercase text-gold-400">The House of ADMERAH®</p>
            <h1 class="font-serif text-5xl sm:text-6xl text-ivory-100 leading-tight">
                Born in Heritage, <br><span class="italic text-gold-gradient">Sculpted for Today</span>
            </h1>
            <p class="text-base sm:text-lg text-ivory-300 max-w-2xl mx-auto leading-relaxed">
                ADMERAH® was founded with a singular conviction: true luxury lives in the quiet weight of a crystal flacon, the supple grain of vegetable-tanned leather, and the effortless drape of fine wool and silk.
            </p>
        </div>
    </section>

    <section class="py-20 bg-obsidian-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
            {{-- Pillar 1: Perfumery --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6">
                    <img src="/images/ultimate-discovery-pack.jpg" alt="ADMERAH Attar Perfumery" class="rounded-xl border border-gold-400/25 shadow-2xl w-full object-cover">
                </div>
                <div class="lg:col-span-6 space-y-5">
                    <span class="text-xs tracking-[0.28em] uppercase text-gold-400">01 · Haute Parfumerie & Attars</span>
                    <h2 class="font-serif text-4xl text-ivory-100">Slow-Macerated Artisanal Blends</h2>
                    <p class="text-sm sm:text-base text-ivory-300 leading-relaxed">
                        Our attars and extraits are composed in small batches using aged Assam agarwood, Kashmiri saffron, Damask rose, and Mysore sandalwood — completely alcohol-free in our attar collection and matured for 90 days before bottling.
                    </p>
                    <a href="{{ route('shop', ['category' => 'fragrances']) }}" class="inline-block text-xs tracking-[0.22em] uppercase text-gold-300 hover:text-gold-200 border-b border-gold-400/40 pb-1">
                        Explore Fragrances →
                    </a>
                </div>
            </div>

            {{-- Pillar 2: Leathercraft --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 lg:order-2">
                    <img src="/images/leather-bag.jpg" alt="ADMERAH Fine Leather Goods" class="rounded-xl border border-gold-400/25 shadow-2xl w-full object-cover">
                </div>
                <div class="lg:col-span-6 lg:order-1 space-y-5">
                    <span class="text-xs tracking-[0.28em] uppercase text-gold-400">02 · Full-Grain Leathercraft</span>
                    <h2 class="font-serif text-4xl text-ivory-100">Wallets & Bags Built for Decades</h2>
                    <p class="text-sm sm:text-base text-ivory-300 leading-relaxed">
                        Every ADMERAH wallet, cardholder, tote, and satchel is cut from full-grain calfskin and saddle leather, hand-edge-painted in obsidian lacquer, and fitted with brushed champagne-gold brass hardware.
                    </p>
                    <a href="{{ route('shop', ['category' => 'leather']) }}" class="inline-block text-xs tracking-[0.22em] uppercase text-gold-300 hover:text-gold-200 border-b border-gold-400/40 pb-1">
                        Explore Leather Goods →
                    </a>
                </div>
            </div>

            {{-- Pillar 3: Tailored Apparel --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6">
                    <img src="/images/luxury-apparel.jpg" alt="ADMERAH Luxury Apparel" class="rounded-xl border border-gold-400/25 shadow-2xl w-full object-cover">
                </div>
                <div class="lg:col-span-6 space-y-5">
                    <span class="text-xs tracking-[0.28em] uppercase text-gold-400">03 · Ready-to-Wear Apparel</span>
                    <h2 class="font-serif text-4xl text-ivory-100">Architectural Tailoring for Men & Women</h2>
                    <p class="text-sm sm:text-base text-ivory-300 leading-relaxed">
                        Designed for quiet confidence across seasons — double-faced cashmere overcoats, luminous mulberry silk blazers, and extra-fine merino knits cut in timeless silhouettes.
                    </p>
                    <a href="{{ route('shop', ['category' => 'apparel']) }}" class="inline-block text-xs tracking-[0.22em] uppercase text-gold-300 hover:text-gold-200 border-b border-gold-400/40 pb-1">
                        Explore Apparel →
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
