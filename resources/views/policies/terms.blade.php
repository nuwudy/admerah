@extends('layouts.app')

@section('title', 'Terms & Conditions — ADMERAH®')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Legal & Compliance</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Terms & Conditions</h1>
            <p class="mt-3 text-xs tracking-wider uppercase text-ivory-400">Last Updated: {{ date('F Y') }} · admerah.com</p>
        </div>
    </section>

    <section class="py-16 bg-obsidian-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-sm sm:text-base text-ivory-200/90 leading-relaxed">
            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">1. Acceptance of Terms</h2>
                <p>
                    Welcome to <strong>ADMERAH®</strong> (https://admerah.com). By accessing, browsing, or purchasing products from our website, you agree to be bound by these Terms & Conditions, along with our <a href="{{ route('policy.privacy') }}" class="text-gold-300 underline">Privacy Policy</a>, <a href="{{ route('policy.refund') }}" class="text-gold-300 underline">Cancellation & Refund Policy</a>, and <a href="{{ route('policy.shipping') }}" class="text-gold-300 underline">Shipping & Delivery Policy</a>.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">2. Products & Descriptions</h2>
                <p>
                    ADMERAH® offers luxury lifestyle products for men and women, including alcohol-free attars, Eau de Parfum, Extrait de Parfum, full-grain leather wallets, leather bags, and tailored apparel. We strive to display accurate photography, specifications, and fragrance notes; however, subtle variations in natural full-grain leather texture and monitor color rendering may occur.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">3. Pricing & Payments</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li>All product prices listed on <strong>admerah.com</strong> are in <strong>Indian Rupees (₹ INR)</strong> and are inclusive of applicable GST unless explicitly stated otherwise.</li>
                    <li>Online payments are securely processed via <strong>Razorpay</strong> (supporting UPI, Credit Cards, Debit Cards, NetBanking, and supported Wallets).</li>
                    <li>We reserve the right to update product prices, offers (such as Discovery Packs), or discontinue items without prior notice. Confirmed orders will always be honored at the price paid at checkout.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">4. Order Acceptance & Cancellation</h2>
                <p>
                    Receipt of an order confirmation signifies that we have received your order request. ADMERAH® reserves the right to cancel any order in cases of stock unavailability, pricing error, or suspected fraudulent activity, in which case a 100% refund will be issued to your original payment method within 5–7 business days.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">5. Intellectual Property</h2>
                <p>
                    All trademarks, logos, crest emblems, packaging designs, product photographs, copy, and code on <strong>admerah.com</strong> are the exclusive intellectual property of ADMERAH®. Unauthorized reproduction, copying, or commercial use is strictly prohibited.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">6. Limitation of Liability</h2>
                <p>
                    For fragrances and attars, please review ingredients and perform a patch test if you have sensitive skin. ADMERAH® shall not be liable for indirect or consequential damages beyond the purchase value of the specific order in question.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">7. Governing Law & Jurisdiction</h2>
                <p>
                    These Terms & Conditions are governed by and construed in accordance with the laws of <strong>India</strong>. Any disputes arising out of or relating to the use of admerah.com shall be subject to the exclusive jurisdiction of the competent courts in <strong>Kochi, Kerala, India</strong>.
                </p>
            </div>
        </div>
    </section>
@endsection
