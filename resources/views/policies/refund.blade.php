@extends('layouts.app')

@section('title', 'Cancellation & Refund Policy — ADMERAH®')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Customer Assurance</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Cancellation & Refund Policy</h1>
            <p class="mt-3 text-xs tracking-wider uppercase text-ivory-400">Clear & Transparent Timelines · admerah.com</p>
        </div>
    </section>

    <section class="py-16 bg-obsidian-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-sm sm:text-base text-ivory-200/90 leading-relaxed">
            {{-- Quick Summary Box for Customers & Compliance Reviewers --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Cancellation Window</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">Within 24 Hours</p>
                    <p class="text-xs text-ivory-400 mt-1">Or anytime prior to dispatch.</p>
                </div>
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Return Window</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">7 Days of Delivery</p>
                    <p class="text-xs text-ivory-400 mt-1">Unused, original sealed packaging.</p>
                </div>
                <div class="p-5 rounded-xl bg-obsidian-900 border border-gold-400/25">
                    <p class="text-[11px] tracking-[0.2em] uppercase text-gold-400">Refund Processing</p>
                    <p class="font-serif text-2xl text-ivory-100 mt-1">5–7 Business Days</p>
                    <p class="text-xs text-ivory-400 mt-1">Credited to original payment method.</p>
                </div>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">1. Order Cancellation</h2>
                <p>
                    You may cancel your order within <strong>24 hours of placing it</strong> or at any time <strong>before the order is dispatched</strong> from our atelier. To cancel, email us at <a href="mailto:admerahcare@gmail.com" class="text-gold-300 underline">admerahcare@gmail.com</a> or call our support line with your Order Reference ID. Once dispatched, orders cannot be cancelled and will fall under our Return Policy.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">2. Return & Exchange Eligibility</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li><strong>Leather Wallets, Bags & Luxury Apparel:</strong> Eligible for return or size exchange within <strong>7 days of delivery</strong>, provided the item is unused, unworn, unwashed, with all original tags, dust bags, and collector boxes intact.</li>
                    <li><strong>Perfumes, Attars & Discovery Packs:</strong> Due to hygiene and personal-care safety standards, opened or used fragrance bottles/attar vials cannot be returned. However, unopened items with intact tamper seals, or any item received <strong>damaged, leaked, broken, or incorrect</strong>, are 100% eligible for a free replacement or full refund.</li>
                    <li><strong>Damaged / Incorrect Delivery:</strong> Please notify us within <strong>48 hours of delivery</strong> with unboxing photos or a brief video so we can arrange an immediate replacement or refund at zero cost to you.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">3. Refund Process & Timeline</h2>
                <p>
                    Once your cancelled order is confirmed or your returned item passes quality inspection at our warehouse:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li>Refunds are initiated within <strong>2 business days</strong> of approval.</li>
                    <li>The refunded amount will be credited to your <strong>original payment method</strong> (UPI, Credit/Debit Card, or NetBanking via Razorpay) within <strong>5–7 business days</strong>, depending on your bank's processing schedule.</li>
                    <li>You will receive an email confirmation with the refund reference ID once processed.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">4. How to Request a Cancellation or Return</h2>
                <p>
                    Contact our concierge team at <a href="mailto:admerahcare@gmail.com" class="text-gold-300 underline">admerahcare@gmail.com</a> or via our <a href="{{ route('contact') }}" class="text-gold-300 underline">Contact Us</a> page with your Order ID, registered email, and reason for request.
                </p>
            </div>
        </div>
    </section>
@endsection
