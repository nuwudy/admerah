@extends('layouts.admin')

@section('title', 'Overview — ADMERAH® Commerce Studio')
@section('page_title', 'Commerce Overview')

@section('content')
    {{-- KPI Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
            <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Total Products</p>
            <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-ivory-400 mt-1">{{ $stats['low_stock'] }} low stock</p>
        </div>
        <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
            <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Total Orders</p>
            <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_orders'] }}</p>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-gold-300 hover:underline mt-1 inline-block">Manage orders →</a>
        </div>
        <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
            <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Order Volume (INR)</p>
            <p class="mt-2 font-serif text-4xl text-gold-300">₹{{ number_format($stats['total_revenue']) }}</p>
            <p class="text-xs text-ivory-400 mt-1">All storefront orders</p>
        </div>
        <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
            <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Concierge Inquiries</p>
            <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_inquiries'] }}</p>
            <a href="{{ route('admin.inquiries.index') }}" class="text-xs text-gold-300 hover:underline mt-1 inline-block">View inbox →</a>
        </div>
    </div>

    {{-- Quick Upload Banner --}}
    <div class="p-6 sm:p-7 rounded-xl bg-obsidian-900 border border-gold-400/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4 admerah-wave-bg">
        <div>
            <p class="text-[11px] tracking-[0.25em] uppercase text-gold-400">Catalog Management</p>
            <h2 class="font-serif text-2xl sm:text-3xl text-ivory-100 mt-1">Ready to add a new creation?</h2>
            <p class="text-xs sm:text-sm text-ivory-300 mt-1">Upload product photography, set INR pricing, variants, stock, and fragrance notes — published instantly to admerah.com.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.products.create') }}" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.2em] uppercase px-6 py-3.5 rounded shadow-xl">
                + Upload Product
            </a>
            <a href="{{ route('admin.products.index') }}" class="border border-gold-400/35 text-gold-200 hover:border-gold-300 text-xs tracking-[0.18em] uppercase px-5 py-3.5 rounded transition">
                All Products
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Products --}}
        <div class="lg:col-span-6 rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-gold-400/15 flex items-center justify-between">
                <h2 class="font-serif text-2xl text-gold-300">Latest Products</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs uppercase tracking-wider text-gold-300 hover:underline">Manage All →</a>
            </div>
            <div class="divide-y divide-gold-400/10">
                @forelse ($recentProducts as $product)
                    <div class="px-6 py-3.5 flex items-center gap-4">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-12 h-14 object-cover rounded border border-gold-400/20 bg-obsidian-950 shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-ivory-100 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-ivory-400">{{ $product->category_label }} · Stock: {{ $product->stock }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-serif text-lg text-gold-300">₹{{ number_format($product->price) }}</p>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-[11px] uppercase tracking-wider text-ivory-300 hover:text-gold-300">Edit</a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-ivory-400">No products in database yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="lg:col-span-6 rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-gold-400/15 flex items-center justify-between">
                <h2 class="font-serif text-2xl text-gold-300">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs uppercase tracking-wider text-gold-300 hover:underline">View All →</a>
            </div>
            <div class="divide-y divide-gold-400/10">
                @forelse ($orders as $order)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="font-mono text-xs text-gold-300">{{ $order->order_reference }}</p>
                            <p class="text-sm text-ivory-100 truncate">{{ $order->full_name }}</p>
                            <p class="text-xs text-ivory-400">{{ $order->city }} · {{ strtoupper($order->payment_method) }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-serif text-lg text-gold-300">₹{{ number_format($order->total) }}</p>
                            <span class="inline-block text-[10px] tracking-[0.16em] uppercase px-2.5 py-0.5 rounded-full border border-gold-400/30 text-ivory-200">{{ $order->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-ivory-400">No orders yet. Orders placed via /checkout will appear here.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Razorpay Compliance Links --}}
    <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
        <h2 class="font-serif text-xl text-gold-300 mb-3">Razorpay Compliance Pages</h2>
        <div class="flex flex-wrap gap-2.5 text-xs tracking-wider uppercase">
            <a href="{{ route('policy.privacy') }}" target="_blank" class="px-3.5 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Privacy Policy ↗</a>
            <a href="{{ route('policy.terms') }}" target="_blank" class="px-3.5 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Terms & Conditions ↗</a>
            <a href="{{ route('policy.refund') }}" target="_blank" class="px-3.5 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Cancellation & Refunds ↗</a>
            <a href="{{ route('policy.shipping') }}" target="_blank" class="px-3.5 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Shipping & Delivery ↗</a>
            <a href="{{ route('contact') }}" target="_blank" class="px-3.5 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Contact Us ↗</a>
        </div>
    </div>
@endsection
