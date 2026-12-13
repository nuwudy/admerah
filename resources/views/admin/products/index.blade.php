@extends('layouts.admin')

@section('title', 'Products — ADMERAH® Commerce Studio')
@section('page_title', 'Product Catalog')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-3">
            <input
                type="text"
                name="q"
                value="{{ $searchQuery }}"
                placeholder="Search products..."
                class="bg-obsidian-900 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-2.5 text-sm text-ivory-100 rounded w-60"
            >
            <select
                name="category"
                onchange="this.form.submit()"
                class="bg-obsidian-900 border border-gold-400/25 text-ivory-200 text-xs uppercase tracking-wider rounded px-3.5 py-2.5 focus:border-gold-400 focus:outline-none"
            >
                <option value="all" @selected($activeCategory === 'all')>All Categories</option>
                <option value="fragrances" @selected($activeCategory === 'fragrances')>Perfumes & Attars</option>
                <option value="wallets" @selected($activeCategory === 'wallets')>Leather Wallets</option>
                <option value="bags" @selected($activeCategory === 'bags')>Leather Bags</option>
                <option value="apparel" @selected($activeCategory === 'apparel')>Luxury Apparel</option>
            </select>
            <button type="submit" class="border border-gold-400/35 hover:border-gold-300 text-gold-200 text-xs uppercase tracking-wider px-4 py-2.5 rounded cursor-pointer">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-6 py-3 rounded shadow text-center">
            + Upload New Product
        </a>
    </div>

    <div class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
        @if ($products->isEmpty())
            <div class="p-14 text-center space-y-4">
                <p class="font-serif text-2xl text-ivory-200">No products found</p>
                <a href="{{ route('admin.products.create') }}" class="inline-block bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-6 py-3 rounded">
                    Upload Your First Product
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-obsidian-950/75 text-[11px] tracking-[0.18em] uppercase text-ivory-400 border-b border-gold-400/15">
                        <tr>
                            <th class="px-6 py-3.5">Product</th>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Price (INR)</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gold-400/10">
                        @foreach ($products as $product)
                            <tr class="hover:bg-obsidian-950/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-12 h-14 object-cover rounded border border-gold-400/20 bg-obsidian-950 shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-medium text-ivory-100">{{ $product->name }}</p>
                                            <p class="text-xs text-ivory-400 truncate max-w-xs">{{ $product->subtitle }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs text-ivory-200">{{ $product->category_label }}</p>
                                    <p class="text-[11px] uppercase tracking-wider text-ivory-400">{{ $product->gender }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-serif text-lg text-gold-300">₹{{ number_format($product->price) }}</span>
                                    @if ($product->compare_price)
                                        <span class="block text-xs text-ivory-400 line-through">₹{{ number_format($product->compare_price) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs {{ $product->stock <= 5 ? 'text-amber-400 font-semibold' : 'text-ivory-200' }}">
                                        {{ $product->stock }} units
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    <span class="inline-block text-[10px] tracking-[0.16em] uppercase px-2.5 py-0.5 rounded-full {{ $product->is_active ? 'bg-gold-400/15 text-gold-300 border border-gold-400/35' : 'bg-white/5 text-ivory-400 border border-white/10' }}">
                                        {{ $product->is_active ? 'Active' : 'Draft' }}
                                    </span>
                                    @if ($product->featured)
                                        <span class="inline-block text-[10px] tracking-[0.14em] uppercase px-2 py-0.5 rounded-full bg-obsidian-950 text-ivory-300 border border-gold-400/20">Featured</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="text-xs text-ivory-400 hover:text-gold-300">View ↗</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-block px-3 py-1.5 rounded border border-gold-400/35 text-xs text-gold-200 hover:bg-gold-400/10">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete {{ addslashes($product->name) }} from the store?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded border border-amber-500/30 text-xs text-amber-300 hover:bg-amber-950/50 cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
