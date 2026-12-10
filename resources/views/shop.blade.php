@extends('layouts.app')

@section('title', 'Collections — ADMERAH® Luxury Lifestyle')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">ADMERAH® Boutique</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">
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
                <p class="mt-3 text-sm text-ivory-300">
                    Showing results for <span class="text-gold-300 font-medium">"{{ $searchQuery }}"</span>
                    <a href="{{ route('shop') }}" class="ml-3 text-xs uppercase tracking-wider text-ivory-400 hover:text-gold-300 underline">Clear</a>
                </p>
            @else
                <p class="mt-3 text-sm text-ivory-300 max-w-2xl">
                    Discover our complete curation of artisanal fragrances, full-grain leather essentials, and tailored clothing crafted for men and women.
                </p>
            @endif
        </div>
    </section>

    <section class="py-12 bg-obsidian-950 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filter Bar --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-8 mb-10 border-b border-gold-400/15">
                {{-- Category Pills --}}
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $catLinks = [
                            'all' => 'All',
                            'fragrances' => 'Perfumes & Attars',
                            'wallets' => 'Wallets',
                            'bags' => 'Bags',
                            'apparel' => 'Apparel',
                        ];
                    @endphp
                    @foreach ($catLinks as $key => $label)
                        <a
                            href="{{ route('shop', array_filter(['category' => $key === 'all' ? null : $key, 'gender' => $activeGender !== 'all' ? $activeGender : null, 'sort' => $activeSort !== 'featured' ? $activeSort : null])) }}"
                            class="px-4 py-2 rounded-full text-xs tracking-[0.16em] uppercase transition border {{ $activeCategory === $key ? 'bg-gold-gradient text-obsidian-950 border-gold-400 font-semibold' : 'border-gold-400/20 text-ivory-300 hover:border-gold-400/60 hover:text-gold-200' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                {{-- Gender & Sort Controls --}}
                <div class="flex flex-wrap items-center gap-4">
                    <div class="inline-flex rounded-full border border-gold-400/20 p-1 bg-obsidian-900 text-[11px] tracking-[0.16em] uppercase">
                        @foreach (['all' => 'All', 'men' => 'Men', 'women' => 'Women'] as $gKey => $gLabel)
                            <a
                                href="{{ route('shop', array_filter(['category' => $activeCategory !== 'all' ? $activeCategory : null, 'gender' => $gKey === 'all' ? null : $gKey, 'sort' => $activeSort !== 'featured' ? $activeSort : null])) }}"
                                class="px-3.5 py-1.5 rounded-full transition {{ $activeGender === $gKey ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-400 hover:text-ivory-100' }}"
                            >
                                {{ $gLabel }}
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2">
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
                            class="bg-obsidian-900 border border-gold-400/25 text-ivory-200 text-xs tracking-wider uppercase rounded px-3.5 py-2.5 focus:outline-none focus:border-gold-400"
                        >
                            <option value="featured" @selected($activeSort === 'featured')>Sort: Featured</option>
                            <option value="bestseller" @selected($activeSort === 'bestseller')>Bestsellers</option>
                            <option value="price-asc" @selected($activeSort === 'price-asc')>Price: Low to High</option>
                            <option value="price-desc" @selected($activeSort === 'price-desc')>Price: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>

            {{-- Product Grid --}}
            @if (count($products) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="py-24 text-center space-y-4">
                    <p class="font-serif text-3xl text-ivory-200">No creations matched your selection</p>
                    <p class="text-sm text-ivory-400">Try clearing your filters or exploring all ADMERAH collections.</p>
                    <a href="{{ route('shop') }}" class="inline-block mt-2 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-7 py-3.5 rounded">
                        View All Creations
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
