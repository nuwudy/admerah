@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Product' : 'Upload Product') . ' — ADMERAH® Commerce Studio')
@section('page_title', $isEdit ? 'Edit Product: ' . $product->name : 'Upload New Product')

@section('content')
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs tracking-[0.18em] uppercase text-gold-300 hover:text-gold-200">
            ← Back to Product Catalog
        </a>
    </div>

    <form
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Left Column: Core Product Info --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                <h2 class="font-serif text-2xl text-gold-300">Product Information</h2>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required placeholder="e.g. Royal Kashmiri Oud — 12ml Attar" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                </div>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Subtitle / Short Tagline</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" placeholder="e.g. 12ml Pure Concentrated Oil · Gold Crest" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Category *</label>
                        <select name="category" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-3 text-sm text-ivory-100 rounded">
                            <option value="fragrances" @selected(old('category', $product->category) === 'fragrances')>Perfumes & Attars</option>
                            <option value="wallets" @selected(old('category', $product->category) === 'wallets')>Leather Wallets</option>
                            <option value="bags" @selected(old('category', $product->category) === 'bags')>Leather Bags</option>
                            <option value="apparel" @selected(old('category', $product->category) === 'apparel')>Luxury Apparel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Gender *</label>
                        <select name="gender" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-3 text-sm text-ivory-100 rounded">
                            <option value="unisex" @selected(old('gender', $product->gender) === 'unisex')>Unisex</option>
                            <option value="men" @selected(old('gender', $product->gender) === 'men')>Men</option>
                            <option value="women" @selected(old('gender', $product->gender) === 'women')>Women</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Badge (Optional)</label>
                        <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="New Arrival / Best Value" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Product Description *</label>
                    <textarea name="short_description" rows="4" required placeholder="Describe the fragrance notes, leather craftsmanship, or fabric details..." class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">{{ old('short_description', $product->short_description) }}</textarea>
                </div>
            </div>

            {{-- Pricing, Inventory & Variants --}}
            <div class="p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                <h2 class="font-serif text-2xl text-gold-300">Pricing, Stock & Variants</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Selling Price (₹ INR) *</label>
                        <input type="number" name="price" min="1" required value="{{ old('price', $product->price) }}" placeholder="1299" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Compare-at MRP (₹)</label>
                        <input type="number" name="compare_price" min="1" value="{{ old('compare_price', $product->compare_price) }}" placeholder="1599" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Stock Quantity *</label>
                        <input type="number" name="stock" min="0" required value="{{ old('stock', $product->stock ?? 25) }}" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-1.5">Options / Sizes / Variants (comma separated)</label>
                    <input
                        type="text"
                        name="variants_text"
                        value="{{ old('variants_text', is_array($product->variants) ? implode(', ', $product->variants) : '') }}"
                        placeholder="e.g. 50ml, 100ml  OR  Obsidian Black, Espresso  OR  S, M, L, XL"
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded"
                    >
                </div>
            </div>

            {{-- Fragrance Notes & Craftsmanship Specs --}}
            <div class="p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                <h2 class="font-serif text-2xl text-gold-300">Fragrance Notes & Specifications (Optional)</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-400 mb-1.5">Top Notes</label>
                        <input type="text" name="notes_top" value="{{ old('notes_top', $product->notes['Top'] ?? '') }}" placeholder="Saffron, Bergamot" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-400 mb-1.5">Heart Notes</label>
                        <input type="text" name="notes_heart" value="{{ old('notes_heart', $product->notes['Heart'] ?? '') }}" placeholder="Aged Oud, Damask Rose" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-400 mb-1.5">Base Notes</label>
                        <input type="text" name="notes_base" value="{{ old('notes_base', $product->notes['Base'] ?? '') }}" placeholder="Sandalwood, Amber" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-3.5 py-2.5 text-sm text-ivory-100 rounded">
                    </div>
                </div>

                @php
                    $detailsLines = '';
                    if (is_array($product->details)) {
                        $detailsLines = collect($product->details)->map(fn ($v, $k) => "{$k}: {$v}")->implode("\n");
                    }
                @endphp
                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-400 mb-1.5">Craftsmanship Details (One per line as Label: Value)</label>
                    <textarea name="details_text" rows="4" placeholder="Volume: 12ml Crystal Roll-On&#10;Concentration: 100% Alcohol-Free Attar&#10;Longevity: 12–18 Hours" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded font-mono">{{ old('details_text', $detailsLines) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Right Column: Image Upload & Visibility --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-4">
                <h2 class="font-serif text-2xl text-gold-300">Product Photography</h2>

                <div class="aspect-square rounded-lg overflow-hidden border border-gold-400/25 bg-obsidian-950 flex items-center justify-center">
                    <img
                        id="product-image-preview"
                        src="{{ $product->image ?: '/images/signature-perfume.jpg' }}"
                        alt="Preview"
                        class="w-full h-full object-cover"
                    >
                </div>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">
                        Main Product Image {{ $isEdit ? '(Leave blank to keep current)' : '*' }}
                    </label>
                    <input
                        type="file"
                        name="image_file"
                        accept="image/jpeg,image/png,image/webp"
                        {{ $isEdit ? '' : 'required' }}
                        onchange="if (this.files && this.files[0]) { document.getElementById('product-image-preview').src = URL.createObjectURL(this.files[0]); }"
                        class="block w-full text-xs text-ivory-300 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:bg-gold-400/20 file:text-gold-200 hover:file:bg-gold-400/30 cursor-pointer"
                    >
                    <p class="text-[11px] text-ivory-400 mt-1.5">JPG, PNG, or WEBP up to 5MB. Square or 4:5 recommended.</p>
                </div>

                <div class="pt-3 border-t border-gold-400/15">
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-ivory-300 mb-2">Additional Gallery Images (Optional)</label>
                    <input
                        type="file"
                        name="gallery_files[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-ivory-300 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:bg-obsidian-950 file:text-ivory-200 cursor-pointer"
                    >
                </div>
            </div>

            <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-4">
                <h2 class="font-serif text-xl text-gold-300">Storefront Visibility</h2>

                <label class="flex items-center gap-3 text-sm text-ivory-200 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="accent-gold-400">
                    <span>Active (Visible on admerah.com)</span>
                </label>

                <label class="flex items-center gap-3 text-sm text-ivory-200 cursor-pointer">
                    <input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured)) class="accent-gold-400">
                    <span>Feature on Homepage</span>
                </label>

                <label class="flex items-center gap-3 text-sm text-ivory-200 cursor-pointer">
                    <input type="checkbox" name="bestseller" value="1" @checked(old('bestseller', $product->bestseller)) class="accent-gold-400">
                    <span>Mark as Bestseller</span>
                </label>

                <button type="submit" class="w-full mt-2 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase py-4 rounded shadow-xl cursor-pointer">
                    {{ $isEdit ? 'Save Product Changes' : 'Publish Product to Store' }}
                </button>
            </div>
        </div>
    </form>
@endsection
