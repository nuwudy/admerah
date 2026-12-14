@extends('layouts.app')

@section('title', 'Contact Us — ADMERAH® Concierge')

@section('content')
    <style>
        .admerah-contact-grid {
            display: grid;
            grid-template-columns: minmax(300px, 0.9fr) minmax(0, 1.3fr);
            gap: 2.5rem;
            align-items: start;
        }
        @media (max-width: 1023px) {
            .admerah-contact-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>

    <section class="bg-obsidian-900 border-b border-gold-400/15 py-16 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Client Concierge</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl text-ivory-100">Contact Us</h1>
            <p class="mt-3 text-sm text-ivory-300 max-w-2xl">
                Questions about an order, fragrance selection, bespoke gifting, or returns? Our ADMERAH® concierge team is ready to assist you.
            </p>
        </div>
    </section>

    <section class="py-16 bg-obsidian-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="admerah-contact-grid">
                {{-- Left: Official Business & Support Details (Required by Razorpay KYC) --}}
                <div class="min-w-0 space-y-6">
                    <div class="p-7 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-6">
                        <div>
                            <p class="text-[11px] tracking-[0.25em] uppercase text-gold-400">Merchant & Operating Details</p>
                            <h2 class="mt-1.5 font-serif text-2xl text-ivory-100">ADMERAH® Lifestyle House</h2>
                        </div>

                        <div class="space-y-4 text-sm text-ivory-300">
                            <div class="border-l border-gold-400/35 pl-4">
                                <p class="text-[11px] tracking-[0.2em] uppercase text-ivory-400">Registered & Operational Address</p>
                                <p class="mt-1 text-ivory-100">
                                    ADMERAH Lifestyle House,<br>
                                    Memon Mohalla, Kochi,<br>
                                    Kerala, India
                                </p>
                            </div>

                            <div class="border-l border-gold-400/35 pl-4">
                                <p class="text-[11px] tracking-[0.2em] uppercase text-ivory-400">Customer Support Email</p>
                                <p class="mt-1">
                                    <a href="mailto:admerahcare@gmail.com" class="text-gold-300 hover:text-gold-200">admerahcare@gmail.com</a>
                                </p>
                            </div>

                            <div class="border-l border-gold-400/35 pl-4">
                                <p class="text-[11px] tracking-[0.2em] uppercase text-ivory-400">Phone & WhatsApp Support</p>
                                <p class="mt-1 text-ivory-100"><a href="tel:+919495249224" class="hover:text-gold-300 transition">+91 94952 49224</a></p>
                            </div>

                            <div class="border-l border-gold-400/35 pl-4">
                                <p class="text-[11px] tracking-[0.2em] uppercase text-ivory-400">Business Hours</p>
                                <p class="mt-1 text-ivory-100">Monday – Saturday: 10:00 AM – 7:00 PM IST</p>
                                <p class="text-xs text-ivory-400">Response time: Within 24 business hours</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 rounded-xl bg-obsidian-900/70 border border-gold-400/15 space-y-2 text-xs text-ivory-300">
                        <p class="text-gold-300 uppercase tracking-[0.2em] font-semibold">Quick Policy Links</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-2 pt-1">
                            <a href="{{ route('policy.shipping') }}" class="hover:text-gold-300 underline underline-offset-4">Shipping & Delivery</a>
                            <a href="{{ route('policy.refund') }}" class="hover:text-gold-300 underline underline-offset-4">Cancellation & Refunds</a>
                            <a href="{{ route('policy.privacy') }}" class="hover:text-gold-300 underline underline-offset-4">Privacy Policy</a>
                            <a href="{{ route('policy.terms') }}" class="hover:text-gold-300 underline underline-offset-4">Terms & Conditions</a>
                        </div>
                    </div>
                </div>

                {{-- Right: Concierge Inquiry Form --}}
                <div class="min-w-0">
                    <div class="p-8 rounded-xl bg-obsidian-900 border border-gold-400/25">
                        <h2 class="font-serif text-3xl text-ivory-100">Send Us a Message</h2>
                        <p class="text-sm text-ivory-400 mt-1">Include your Order Reference ID if inquiring about an existing purchase.</p>

                        @if (session('contact_success'))
                            <div class="mt-6 p-4 rounded-lg bg-gold-400/15 border border-gold-400/40 text-sm text-gold-200">
                                ✦ {{ session('contact_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mt-6 p-4 rounded-lg bg-amber-950/60 border border-amber-500/40 text-xs text-amber-200 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <p>• {{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Full Name *</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                                </div>
                                <div>
                                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Email Address *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Phone Number</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+91" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                                </div>
                                <div>
                                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Subject *</label>
                                    <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Order Inquiry / Product Question / Return" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Message *</label>
                                <textarea name="message" rows="5" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase px-8 py-4 rounded cursor-pointer">
                                Send Concierge Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
