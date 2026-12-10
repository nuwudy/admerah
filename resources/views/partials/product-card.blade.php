<article class="card-luxury rounded-lg overflow-hidden group flex flex-col">
    <div class="relative aspect-[4/5] overflow-hidden bg-obsidian-900">
        <a href="{{ route('product.show', $product['slug']) }}" class="block w-full h-full">
            <img
                src="{{ $product['image'] }}"
                alt="{{ $product['name'] }}"
                loading="lazy"
                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 ease-out"
            >
        </a>

        @if (!empty($product['badge']))
            <span class="absolute top-3.5 left-3.5 bg-obsidian-950/85 backdrop-blur-md border border-gold-400/40 text-gold-200 text-[10px] tracking-[0.18em] uppercase px-3 py-1 rounded-full">
                {{ $product['badge'] }}
            </span>
        @endif

        <span class="absolute top-3.5 right-3.5 bg-obsidian-950/75 text-ivory-300 text-[10px] tracking-[0.16em] uppercase px-2.5 py-1 rounded-full border border-white/10">
            {{ ucfirst($product['gender']) }}
        </span>

        <div class="absolute inset-x-3.5 bottom-3.5 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
            <button
                type="button"
                data-add-to-bag
                data-slug="{{ $product['slug'] }}"
                data-name="{{ $product['name'] }}"
                data-price="{{ $product['price'] }}"
                data-image="{{ $product['image'] }}"
                data-category="{{ $product['category_label'] }}"
                data-variant="{{ $product['variants'][0] ?? 'Standard' }}"
                class="w-full bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.2em] uppercase py-3 rounded shadow-xl cursor-pointer"
            >
                Quick Add · ₹{{ number_format($product['price']) }}
            </button>
        </div>
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <p class="text-[10px] tracking-[0.24em] uppercase text-gold-400/90">{{ $product['category_label'] }}</p>
            <h3 class="mt-1.5 font-serif text-xl text-ivory-100 group-hover:text-gold-200 transition leading-snug">
                <a href="{{ route('product.show', $product['slug']) }}">{{ $product['name'] }}</a>
            </h3>
            <p class="mt-1 text-xs text-ivory-400 line-clamp-1">{{ $product['subtitle'] }}</p>
        </div>

        <div class="mt-4 pt-3.5 border-t border-gold-400/15 flex items-center justify-between">
            <div class="flex items-baseline gap-2">
                <span class="font-serif text-xl text-gold-300 font-semibold">₹{{ number_format($product['price']) }}</span>
                @if (!empty($product['compare_price']) && $product['compare_price'] > $product['price'])
                    <span class="text-xs text-ivory-400/70 line-through">₹{{ number_format($product['compare_price']) }}</span>
                @endif
            </div>
            <a href="{{ route('product.show', $product['slug']) }}" class="text-[11px] tracking-[0.18em] uppercase text-ivory-200 hover:text-gold-300 transition">
                View →
            </a>
        </div>
    </div>
</article>
