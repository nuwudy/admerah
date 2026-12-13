@extends('layouts.app')

@section('title', 'Shipping & Delivery Policy — ADMERAH®')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Logistics & Fulfillment</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Shipping & Delivery Policy</h1>
            <p class="mt-3 text-xs tracking-wider uppercase text-ivory-400">Pan-India & Express Fulfillment · admerah.com</p>
        </div>
    </section>

    <section class="py-16 bg-obsidian-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-sm sm:text-base text-ivory-200/90 leading-relaxed">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Order Processing</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">1–2 Business Days</p>
                    <p class="text-xs text-ivory-400 mt-1">Hand-inspected & gift-packed.</p>
                </div>
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Delivery Timeline</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">3–7 Business Days</p>
                    <p class="text-xs text-ivory-400 mt-1">Across all serviceable Indian PIN codes.</p>
                </div>
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Complimentary Shipping</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">Above ₹1,999</p>
                    <p class="text-xs text-ivory-400 mt-1">Flat ₹99 on orders below ₹1,999.</p>
                </div>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">1. Order Processing Time</h2>
                <p>
                    All confirmed orders placed on <strong>admerah.com</strong> are quality-checked, sealed in protective luxury packaging, and dispatched within <strong>1–2 business days</strong> (Monday through Saturday, excluding national public holidays).
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">2. Domestic Delivery Timelines (India)</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li><strong>Metro Cities:</strong> Estimated delivery within <strong>3–5 business days</strong> from dispatch.</li>
                    <li><strong>Rest of India & Remote PIN Codes:</strong> Estimated delivery within <strong>5–7 business days</strong> from dispatch.</li>
                    <li>We partner with trusted national courier networks (such as BlueDart, Delhivery, and DTDC) with specialized handling for glass fragrance flacons.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">3. Shipping Charges</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li><strong>Orders of ₹1,999 and above:</strong> Complimentary Express Delivery (₹0).</li>
                    <li><strong>Orders below ₹1,999:</strong> Flat standard shipping fee of ₹99, displayed clearly at checkout prior to payment.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">4. Order Tracking & Delivery Support</h2>
                <p>
                    Once your order is dispatched, a tracking number and live courier link will be emailed and sent via SMS/WhatsApp to your registered contact details. If your package is delayed beyond 7 business days or arrives damaged, please reach out immediately at <a href="mailto:admerahcare@gmail.com" class="text-gold-300 underline">admerahcare@gmail.com</a> or visit our <a href="{{ route('contact') }}" class="text-gold-300 underline">Contact Us</a> page.
                </p>
            </div>
        </div>
    </section>
@endsection
