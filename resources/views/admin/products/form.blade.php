@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Product' : 'Upload Product') . ' — ADMERAH® Commerce Studio')
@section('page_title', $isEdit ? 'Edit Product' : 'Upload New Product')

@section('content')
    <style>
        .adm-product-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 2rem;
            align-items: start;
            width: 100%;
        }
        @media (max-width: 1024px) {
            .adm-product-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .adm-photo-preview {
            width: 100%;
            height: 280px;
            position: relative;
            overflow: hidden;
        }
        .adm-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-xs tracking-[0.18em] uppercase text-gold-300 hover:text-gold-200 transition">
            <span>←</span>
            <span>Back to Products</span>
        </a>
        <p class="text-xs text-ivory-400">Fields marked with <span class="text-gold-300">*</span> are required. Changes publish immediately to admerah.com.</p>
    </div>

    <form
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="adm-product-grid"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Left Column: Product Details --}}
        <div class="min-w-0 space-y-6">
            {{-- Card 1: Basics --}}
            <div class="p-6 sm:p-7 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                <div>
                    <h2 class="font-serif text-2xl text-gold-300">1. Product Basics</h2>
                    <p class="text-xs text-ivory-400 mt-0.5">Name, category, and story shown on the storefront.</p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-ivory-200 mb-2">Product Name <span class="text-gold-400">*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        required
                        placeholder="e.g. Royal Kashmiri Oud — 12ml Attar"
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium text-ivory-200 mb-2">Short Tagline <span class="text-ivory-400 font-normal">(optional)</span></label>
                    <input
                        type="text"
                        name="subtitle"
                        value="{{ old('subtitle', $product->subtitle) }}"
                        placeholder="e.g. 12ml Pure Concentrated Oil · Gold Crest"
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg"
                    >
                </div>

                {{-- Category & Gender Selector --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Category <span class="text-gold-400">*</span></label>
                        <select name="category" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg">
                            <option value="fragrances" @selected(old('category', $product->category) === 'fragrances')>Perfumes & Attars</option>
                            <option value="wallets" @selected(old('category', $product->category) === 'wallets')>Leather Wallets</option>
                            <option value="bags" @selected(old('category', $product->category) === 'bags')>Leather Bags</option>
                            <option value="apparel" @selected(old('category', $product->category) === 'apparel')>Luxury Apparel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">For Whom <span class="text-gold-400">*</span></label>
                        <select name="gender" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg">
                            <option value="unisex" @selected(old('gender', $product->gender) === 'unisex')>Unisex (Men & Women)</option>
                            <option value="men" @selected(old('gender', $product->gender) === 'men')>Men</option>
                            <option value="women" @selected(old('gender', $product->gender) === 'women')>Women</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-ivory-200 mb-2">Description <span class="text-gold-400">*</span></label>
                    <textarea
                        name="short_description"
                        rows="4"
                        required
                        placeholder="Describe what makes this piece special — scent profile, full-grain leather feel, or fabric tailoring..."
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg leading-relaxed"
                    >{{ old('short_description', $product->short_description) }}</textarea>
                </div>
            </div>

            {{-- Card 2: Pricing, Stock & Options --}}
            <div class="p-6 sm:p-7 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                <div>
                    <h2 class="font-serif text-2xl text-gold-300">2. Pricing, Stock & Options</h2>
                    <p class="text-xs text-ivory-400 mt-0.5">All prices are displayed in Indian Rupees (₹ INR).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Selling Price (₹) <span class="text-gold-400">*</span></label>
                        <input type="number" name="price" min="1" required value="{{ old('price', $product->price) }}" placeholder="1299" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Original MRP (₹)</label>
                        <input type="number" name="compare_price" min="1" value="{{ old('compare_price', $product->compare_price) }}" placeholder="1599" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Stock Units <span class="text-gold-400">*</span></label>
                        <input type="number" name="stock" min="0" required value="{{ old('stock', $product->stock ?? 25) }}" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Sizes / Variants <span class="text-ivory-400 font-normal">(comma separated)</span></label>
                        <input
                            id="variants-input"
                            type="text"
                            name="variants_text"
                            value="{{ old('variants_text', is_array($product->variants) ? implode(', ', $product->variants) : '') }}"
                            placeholder="e.g. 6ml, 12ml  or  S, M, L, XL"
                            class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg"
                        >
                        <div class="flex flex-wrap gap-1.5 mt-2">
                            <button type="button" onclick="document.getElementById('variants-input').value='6ml, 12ml'" class="text-[11px] px-2.5 py-1 rounded bg-obsidian-950 border border-gold-400/20 text-ivory-300 hover:border-gold-400 hover:text-gold-200 cursor-pointer">Attar (6ml, 12ml)</button>
                            <button type="button" onclick="document.getElementById('variants-input').value='50ml, 100ml'" class="text-[11px] px-2.5 py-1 rounded bg-obsidian-950 border border-gold-400/20 text-ivory-300 hover:border-gold-400 hover:text-gold-200 cursor-pointer">Perfume (50ml, 100ml)</button>
                            <button type="button" onclick="document.getElementById('variants-input').value='Obsidian Black, Espresso'" class="text-[11px] px-2.5 py-1 rounded bg-obsidian-950 border border-gold-400/20 text-ivory-300 hover:border-gold-400 hover:text-gold-200 cursor-pointer">Leather Colors</button>
                            <button type="button" onclick="document.getElementById('variants-input').value='S, M, L, XL'" class="text-[11px] px-2.5 py-1 rounded bg-obsidian-950 border border-gold-400/20 text-ivory-300 hover:border-gold-400 hover:text-gold-200 cursor-pointer">Apparel (S–XL)</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-ivory-200 mb-2">Highlight Badge <span class="text-ivory-400 font-normal">(optional)</span></label>
                        <input
                            type="text"
                            name="badge"
                            value="{{ old('badge', $product->badge) }}"
                            placeholder="e.g. New Arrival, Bestseller, 9+1 Free"
                            class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg"
                        >
                    </div>
                </div>
            </div>

            {{-- Card 3: Collapsible Fragrance Notes & Specs --}}
            <details class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden group" {{ $isEdit && (!empty($product->notes) || !empty($product->details)) ? 'open' : '' }}>
                <summary class="px-6 sm:px-7 py-5 cursor-pointer flex items-center justify-between select-none list-none">
                    <div>
                        <h2 class="font-serif text-xl text-gold-300">3. Fragrance Notes & Specifications <span class="text-xs font-sans text-ivory-400 font-normal ml-1">(Optional)</span></h2>
                        <p class="text-xs text-ivory-400 mt-0.5">Click to add Top/Heart/Base perfume notes or leather/fabric specs.</p>
                    </div>
                    <span class="text-gold-300 text-sm group-open:rotate-180 transition-transform">▾</span>
                </summary>

                <div class="px-6 sm:px-7 pb-7 pt-2 border-t border-gold-400/15 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs text-ivory-300 mb-1.5">Top Notes</label>
                            <input type="text" name="notes_top" value="{{ old('notes_top', $product->notes['Top'] ?? '') }}" placeholder="Saffron, Bergamot" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-xs text-ivory-300 mb-1.5">Heart Notes</label>
                            <input type="text" name="notes_heart" value="{{ old('notes_heart', $product->notes['Heart'] ?? '') }}" placeholder="Aged Oud, Rose" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-xs text-ivory-300 mb-1.5">Base Notes</label>
                            <input type="text" name="notes_base" value="{{ old('notes_base', $product->notes['Base'] ?? '') }}" placeholder="Sandalwood, Amber" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded-lg">
                        </div>
                    </div>

                    @php
                        $detailsLines = '';
                        if (is_array($product->details)) {
                            $detailsLines = collect($product->details)->map(fn ($v, $k) => "{$k}: {$v}")->implode("\n");
                        }
                    @endphp
                    <div>
                        <label class="block text-xs text-ivory-300 mb-1.5">Extra Specs (one per line as <code class="text-gold-300">Label: Value</code>)</label>
                        <textarea name="details_text" rows="3" placeholder="Volume: 12ml Crystal Roll-On&#10;Longevity: 12–18 Hours&#10;Packaging: Obsidian Gold Box" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded-lg font-mono">{{ old('details_text', $detailsLines) }}</textarea>
                    </div>
                </div>
            </details>
        </div>

        {{-- Right Column: Image Upload & Publish --}}
        <div class="min-w-0 space-y-6">
            <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-5">
                <div>
                    <h2 class="font-serif text-2xl text-gold-300">Product Photos</h2>
                    <p class="text-xs text-ivory-400 mt-0.5">Click the photo box below to choose an image from your device.</p>
                </div>

                {{-- Clickable Upload Preview Box --}}
                <label for="main-image-input" class="adm-photo-preview block rounded-xl border-2 border-dashed border-gold-400/35 hover:border-gold-400 bg-obsidian-950 cursor-pointer group transition">
                    <img
                        id="product-image-preview"
                        src="{{ $product->image ?: '/images/signature-perfume.jpg' }}"
                        alt="Product preview"
                        class="group-hover:opacity-75 transition"
                    >
                    <div class="absolute inset-x-4 bottom-4 bg-obsidian-950/85 backdrop-blur-sm border border-gold-400/35 rounded-lg py-2.5 px-4 text-center">
                        <p class="text-xs font-medium text-gold-200">Click to Upload Main Photo {{ $isEdit ? '' : '*' }}</p>
                        <p id="main-image-filename" class="text-[11px] text-ivory-400 mt-0.5 truncate">JPG, PNG, or WEBP (Max 5MB)</p>
                    </div>
                </label>

                <input
                    id="main-image-input"
                    type="file"
                    name="image_file"
                    accept="image/jpeg,image/png,image/webp"
                    {{ $isEdit ? '' : 'required' }}
                    onchange="if (this.files && this.files[0]) { document.getElementById('product-image-preview').src = URL.createObjectURL(this.files[0]); document.getElementById('main-image-filename').textContent = this.files[0].name; }"
                    class="hidden"
                >

                <div class="pt-3 border-t border-gold-400/15">
                    <label class="block text-xs font-medium text-ivory-300 mb-2">Extra Gallery Photos <span class="text-ivory-400 font-normal">(optional)</span></label>
                    <input
                        type="file"
                        name="gallery_files[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-ivory-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-gold-400/30 file:bg-obsidian-950 file:text-gold-200 hover:file:bg-gold-400/10 cursor-pointer"
                    >
                </div>
            </div>

            <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-4">
                <h2 class="font-serif text-xl text-gold-300">Publish Settings</h2>

                <div class="space-y-3 text-sm text-ivory-200">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="w-4 h-4 accent-gold-400">
                        <span>Visible on Storefront (Active)</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured)) class="w-4 h-4 accent-gold-400">
                        <span>Feature on Homepage</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="bestseller" value="1" @checked(old('bestseller', $product->bestseller)) class="w-4 h-4 accent-gold-400">
                        <span>Mark as Bestseller</span>
                    </label>
                </div>

                <button type="submit" class="w-full mt-2 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase py-4 rounded-lg shadow-xl cursor-pointer">
                    {{ $isEdit ? 'Save Product Changes' : 'Publish Product Now' }}
                </button>
            </div>
        </div>
    </form>
@endsection
