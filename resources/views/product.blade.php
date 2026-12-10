@extends('layouts.app')

@section('title', $product['name'] . ' — ADMERAH®')
@section('meta_description', $product['short_description'])

@section('content')
    <section class="py-12 lg:py-16 bg-obsidian-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs tracking-[0.18em] uppercase text-ivory-400 mb-10">
                <a href="{{ route('home') }}" class="hover:text-gold-300 transition">Home</a>
                <span>/</span>
                <a href="{{ route('shop', ['category' => $product['category']]) }}" class="hover:text-gold-300 transition">{{ $product['category_label'] }}</a>
                <span>/</span>
                <span class="text-gold-300 truncate">{{ $product['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                {{-- Left: Image Gallery --}}
                <div class="lg:col-span-6 space-y-4">
                    <div class="relative rounded-xl overflow-hidden border border-gold-400/25 bg-obsidian-900 aspect-square">
                        <img
                            id="product-main-image"
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            class="w-full h-full object-cover"
                        >
                        @if (!empty($product['badge']))
                            <span class="absolute top-4 left-4 bg-gold-gradient text-obsidian-950 font-bold text-[10px] tracking-[0.18em] uppercase px-3.5 py-1.5 rounded-full shadow-lg">
                                {{ $product['badge'] }}
                            </span>
                        @endif
                    </div>

                    @if (count($product['gallery']) > 1)
                        <div class="grid grid-cols-4 gap-3">
                            @foreach ($product['gallery'] as $index => $img)
                                <button
                                    type="button"
                                    data-gallery-thumb="{{ $img }}"
                                    class="aspect-square rounded-lg overflow-hidden border {{ $index === 0 ? 'border-gold-400' : 'border-gold-400/20' }} hover:border-gold-300 transition cursor-pointer bg-obsidian-900"
                                >
                                    <img src="{{ $img }}" alt="{{ $product['name'] }} view {{ $index + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right: Luxury Product Details --}}
                <div class="lg:col-span-6 space-y-7">
                    <div class="space-y-3 border-b border-gold-400/15 pb-6">
                        <div class="flex items-center gap-3 text-[11px] tracking-[0.25em] uppercase text-gold-400">
                            <span>{{ $product['category_label'] }}</span>
                            <span>•</span>
                            <span>{{ ucfirst($product['gender']) }}</span>
                        </div>
                        <h1 class="font-serif text-4xl sm:text-5xl text-ivory-100 leading-tight">{{ $product['name'] }}</h1>
                        <p class="text-sm tracking-wide text-ivory-300">{{ $product['subtitle'] }}</p>

                        <div class="pt-2 flex items-baseline gap-3">
                            <span class="font-serif text-3xl text-gold-300 font-semibold">₹{{ number_format($product['price']) }}</span>
                            @if (!empty($product['compare_price']) && $product['compare_price'] > $product['price'])
                                <span class="text-base text-ivory-400 line-through">₹{{ number_format($product['compare_price']) }}</span>
                                <span class="text-xs tracking-wider uppercase text-gold-200 bg-gold-400/15 border border-gold-400/30 px-2.5 py-0.5 rounded-full">
                                    Save ₹{{ number_format($product['compare_price'] - $product['price']) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="text-sm sm:text-base text-ivory-200/90 leading-relaxed">
                        {{ $product['short_description'] }}
                    </p>

                    {{-- Variant Selector --}}
                    @if (!empty($product['variants']))
                        <div class="space-y-3" data-variant-group>
                            <label class="block text-xs tracking-[0.22em] uppercase text-gold-300">Select Option</label>
                            <input type="hidden" data-selected-variant value="{{ $product['variants'][0] }}">
                            <div class="flex flex-wrap gap-2.5">
                                @foreach ($product['variants'] as $vIdx => $variant)
                                    <button
                                        type="button"
                                        data-variant-pill="{{ $variant }}"
                                        class="px-4 py-2.5 rounded text-xs tracking-wider transition border cursor-pointer {{ $vIdx === 0 ? 'border-gold-400 bg-gold-400/15 text-gold-200' : 'border-gold-400/20 text-ivory-300 hover:border-gold-400/50' }}"
                                    >
                                        {{ $variant }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Quantity & Add to Bag --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <div class="flex items-center border border-gold-400/30 rounded bg-obsidian-900 w-fit">
                            <span class="px-4 text-[11px] tracking-[0.2em] uppercase text-ivory-400">Qty</span>
                            <input
                                type="number"
                                min="1"
                                max="10"
                                value="1"
                                data-product-qty
                                class="w-16 bg-transparent py-3.5 text-center text-sm text-ivory-100 focus:outline-none"
                            >
                        </div>

                        <button
                            type="button"
                            data-add-to-bag
                            data-slug="{{ $product['slug'] }}"
                            data-name="{{ $product['name'] }}"
                            data-price="{{ $product['price'] }}"
                            data-image="{{ $product['image'] }}"
                            data-category="{{ $product['category_label'] }}"
                            class="flex-1 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase py-4 px-8 rounded shadow-2xl cursor-pointer"
                        >
                            Add to Shopping Bag
                        </button>
                    </div>

                    {{-- Olfactory Pyramid (Fragrances Only) --}}
                    @if (!empty($product['notes']))
                        <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-4">
                            <h3 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">Olfactory Architecture</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                @foreach ($product['notes'] as $layer => $notes)
                                    <div class="border-l border-gold-400/35 pl-3.5">
                                        <p class="text-[10px] tracking-[0.22em] uppercase text-ivory-400">{{ $layer }} Notes</p>
                                        <p class="mt-1 text-sm text-ivory-100">{{ $notes }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Specifications --}}
                    <div class="border-t border-gold-400/15 pt-6 space-y-3">
                        <h3 class="text-xs tracking-[0.25em] uppercase text-gold-300 font-semibold">Craftsmanship & Details</h3>
                        <dl class="divide-y divide-gold-400/10 text-sm">
                            @foreach ($product['details'] as $key => $val)
                                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1">
                                    <dt class="text-ivory-400">{{ $key }}</dt>
                                    <dd class="text-ivory-100 sm:text-right">{{ $val }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Related Creations --}}
            @if (count($related) > 0)
                <div class="mt-24 pt-16 border-t border-gold-400/15">
                    <div class="flex items-end justify-between mb-10">
                        <div>
                            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Complete the Look</p>
                            <h2 class="mt-2 font-serif text-3xl sm:text-4xl text-ivory-100">You May Also Admire</h2>
                        </div>
                        <a href="{{ route('shop') }}" class="text-xs tracking-[0.2em] uppercase text-gold-300 hover:text-gold-200">View All →</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($related as $item)
                            @include('partials.product-card', ['product' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
