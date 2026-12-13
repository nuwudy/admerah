@extends('layouts.app')

@section('title', 'Privacy Policy — ADMERAH®')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Legal & Compliance</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Privacy Policy</h1>
            <p class="mt-3 text-xs tracking-wider uppercase text-ivory-400">Last Updated: {{ date('F Y') }} · Effective for admerah.com</p>
        </div>
    </section>

    <section class="py-16 bg-obsidian-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-sm sm:text-base text-ivory-200/90 leading-relaxed">
            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">1. Introduction</h2>
                <p>
                    ADMERAH® ("we", "our", "us"), operating the website <strong>https://admerah.com</strong>, is committed to safeguarding the privacy and personal data of every visitor and customer. This Privacy Policy explains how we collect, use, disclose, and protect your personal information when you browse or purchase our perfumes, attars, leather wallets, leather bags, and apparel.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">2. Information We Collect</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li><strong>Identity & Contact Details:</strong> Full name, email address, phone number, billing address, and shipping address provided during checkout or via our Contact Us form.</li>
                    <li><strong>Order & Transaction Details:</strong> Products purchased, order totals in Indian Rupees (₹ INR), order reference IDs, and delivery preferences.</li>
                    <li><strong>Payment Information:</strong> All online payments are processed securely through <strong>Razorpay</strong> (a PCI-DSS Level 1 compliant payment gateway). We do not store your credit/debit card numbers, CVV, UPI PINs, or net banking credentials on our servers.</li>
                    <li><strong>Technical & Cookie Data:</strong> Browser type, IP address, device information, and essential cookies/local storage used to preserve your shopping bag and site preferences.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">3. How We Use Your Information</h2>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li>To process, confirm, pack, and deliver your orders accurately.</li>
                    <li>To send order confirmations, shipping updates, invoices, and customer support replies.</li>
                    <li>To process refunds, exchanges, or cancellations in accordance with our Refund Policy.</li>
                    <li>To prevent fraud, unauthorized transactions, and ensure platform security.</li>
                    <li>To share Private Circle announcements and launches only when you explicitly subscribe.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">4. Third-Party Sharing & Payment Security</h2>
                <p>
                    We never sell or rent your personal information. We share necessary data only with trusted service partners strictly to fulfill your order:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-ivory-300">
                    <li><strong>Payment Processing:</strong> Razorpay Software Private Limited, governed by PCI-DSS security standards and Razorpay's Privacy Policy.</li>
                    <li><strong>Logistics & Courier Partners:</strong> Shipping details (name, address, phone) are shared with our delivery partners solely to deliver your package.</li>
                    <li><strong>Legal Compliance:</strong> When required by applicable Indian law, court order, or regulatory authority.</li>
                </ul>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">5. Data Security & Retention</h2>
                <p>
                    Our website is encrypted end-to-end with HTTPS/TLS SSL certificates. We retain order and invoice records only for as long as necessary to fulfill orders, provide after-sales support, and comply with Indian tax and accounting laws.
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="font-serif text-2xl text-gold-300">6. Your Rights & Grievance Officer</h2>
                <p>
                    You may request access to, correction of, or deletion of your personal data at any time by contacting our Grievance & Privacy Officer:
                </p>
                <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-1.5 text-sm text-ivory-300">
                    <p><strong class="text-gold-300">Brand / Merchant:</strong> ADMERAH® Lifestyle House</p>
                    <p><strong class="text-gold-300">Address:</strong> Memon Mohalla, Kochi, Kerala, India</p>
                    <p><strong class="text-gold-300">Email:</strong> admerahcare@gmail.com</p>
                    <p><strong class="text-gold-300">Phone:</strong> +91 94952 49224 (Mon–Sat, 10:00 AM – 7:00 PM IST)</p>
                    <p><strong class="text-gold-300">Website:</strong> https://admerah.com</p>
                </div>
            </div>
        </div>
    </section>
@endsection
