@extends('layouts.app')

@section('title', 'Secure Checkout — ADMERAH®')

@section('content')
    <style>
        .admerah-checkout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(340px, 0.95fr);
            gap: 2.5rem;
            align-items: start;
            width: 100%;
        }
        .admerah-checkout-summary {
            position: sticky;
            top: 6.5rem;
        }
        .admerah-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        .admerah-row-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (max-width: 1023px) {
            .admerah-checkout-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 1.75rem;
            }
            .admerah-checkout-summary {
                position: static;
            }
        }
        @media (max-width: 639px) {
            .admerah-row-2,
            .admerah-row-3 {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>

    <section class="bg-obsidian-900 border-b border-gold-400/15 py-12 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Encrypted Checkout</p>
                <h1 class="mt-2 font-serif text-4xl text-ivory-100">Complete Your Order</h1>
            </div>
            <div class="flex items-center gap-3 text-xs text-ivory-300">
                <span class="px-3 py-1 rounded-full border border-gold-400/30 bg-obsidian-950 text-gold-300">256-Bit SSL</span>
                <span class="px-3 py-1 rounded-full border border-gold-400/30 bg-obsidian-950 text-ivory-200">Secured by Razorpay</span>
            </div>
        </div>
    </section>

    <section class="py-14 bg-obsidian-950 min-h-[65vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Empty Cart State --}}
            <div id="checkout-empty" class="hidden py-20 text-center space-y-4">
                <p class="font-serif text-3xl text-ivory-200">Your shopping bag is currently empty</p>
                <p class="text-sm text-ivory-400">Add a perfume, discovery pack, leather piece, or garment before checking out.</p>
                <a href="{{ route('shop') }}" class="inline-block mt-2 bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase px-8 py-4 rounded">
                    Explore Collections
                </a>
            </div>

            {{-- Order Confirmed State --}}
            <div id="checkout-confirmed" class="hidden max-w-2xl mx-auto py-12 text-center space-y-6 p-8 sm:p-10 rounded-xl bg-obsidian-900 border border-gold-400/35">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-400/15 border border-gold-400/50 flex items-center justify-center text-gold-300 text-2xl">✦</div>
                <p class="text-xs tracking-[0.3em] uppercase text-gold-400">Order Registered</p>
                <h2 class="font-serif text-4xl text-ivory-100">Thank You for Choosing ADMERAH®</h2>
                <p id="checkout-confirmed-message" class="text-sm text-ivory-300 leading-relaxed"></p>
                <p class="text-xs text-ivory-400">
                    Dispatch within 1–2 business days · Delivery in 3–7 business days · Support: <a href="mailto:admerahcare@gmail.com" class="text-gold-300 underline">admerahcare@gmail.com</a>
                </p>
                <a href="{{ route('shop') }}" class="inline-block bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.22em] uppercase px-8 py-3.5 rounded">
                    Continue Exploring
                </a>
            </div>

            {{-- Main Checkout Grid --}}
            <div id="checkout-grid" class="admerah-checkout-grid">
                {{-- Left: Shipping & Payment Form --}}
                <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="min-w-0 space-y-8">
                    @csrf
                    <input type="hidden" name="items_json" id="checkout-items-json" value="[]">
                    <input type="hidden" name="subtotal" id="checkout-subtotal-input" value="0">
                    <input type="hidden" name="shipping" id="checkout-shipping-input" value="0">
                    <input type="hidden" name="total" id="checkout-total-input" value="0">

                    <div class="p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                        <h2 class="font-serif text-2xl text-gold-300">1. Contact & Shipping Address</h2>

                        <div class="admerah-row-2">
                            <div>
                                <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">Full Name *</label>
                                <input type="text" name="full_name" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                            </div>
                            <div>
                                <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">Phone Number *</label>
                                <input type="tel" name="phone" required placeholder="+91 94952 49224" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">Email Address *</label>
                            <input type="email" name="email" required placeholder="you@example.com" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                        </div>

                        <div>
                            <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">Street Address & Landmark *</label>
                            <input type="text" name="address" required placeholder="House / Flat No., Street, Area" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                        </div>

                        <div class="admerah-row-3">
                            <div>
                                <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">City *</label>
                                <input type="text" name="city" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                            </div>
                            <div>
                                <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">State *</label>
                                <input type="text" name="state" required class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                            </div>
                            <div>
                                <label class="block text-[11px] tracking-[0.18em] uppercase text-ivory-300 mb-1.5">PIN Code *</label>
                                <input type="text" name="pincode" required maxlength="6" placeholder="560001" class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded">
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/20 space-y-5">
                        <h2 class="font-serif text-2xl text-gold-300">2. Payment Method</h2>

                        <div class="space-y-3">
                            <label class="flex items-start gap-3.5 p-4 rounded-lg border border-gold-400/45 bg-obsidian-950 cursor-pointer">
                                <input type="radio" name="payment_method" value="razorpay" checked class="mt-1 accent-gold-400">
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-sm font-medium text-ivory-100">Razorpay Secure Online Payment</span>
                                        <span class="text-[10px] tracking-[0.18em] uppercase px-2.5 py-0.5 rounded bg-gold-400/15 text-gold-300 border border-gold-400/30">Recommended</span>
                                    </div>
                                    <p class="text-xs text-ivory-400 mt-1">Pay seamlessly via UPI (GPay, PhonePe, Paytm), Credit/Debit Cards (Visa, Mastercard, RuPay), NetBanking & Wallets.</p>
                                </div>
                            </label>

                            <label class="flex items-start gap-3.5 p-4 rounded-lg border border-gold-400/20 bg-obsidian-950/60 hover:border-gold-400/40 cursor-pointer transition">
                                <input type="radio" name="payment_method" value="cod" class="mt-1 accent-gold-400">
                                <div class="flex-1">
                                    <span class="text-sm font-medium text-ivory-100">Cash on Delivery (Select Indian PIN Codes)</span>
                                    <p class="text-xs text-ivory-400 mt-1">Pay in cash or UPI upon delivery. Subject to phone confirmation.</p>
                                </div>
                            </label>
                        </div>

                        <label class="flex items-start gap-3 pt-2 text-xs text-ivory-300 cursor-pointer">
                            <input type="checkbox" name="accept_policies" value="1" required class="mt-0.5 accent-gold-400">
                            <span>
                                I agree to the ADMERAH®
                                <a href="{{ route('policy.terms') }}" target="_blank" class="text-gold-300 underline">Terms & Conditions</a>,
                                <a href="{{ route('policy.privacy') }}" target="_blank" class="text-gold-300 underline">Privacy Policy</a>,
                                <a href="{{ route('policy.refund') }}" target="_blank" class="text-gold-300 underline">Cancellation & Refund Policy</a>, and
                                <a href="{{ route('policy.shipping') }}" target="_blank" class="text-gold-300 underline">Shipping Policy</a>.
                            </span>
                        </label>

                        <p id="checkout-error" class="hidden text-xs text-amber-400"></p>

                        <button type="submit" id="checkout-submit-btn" class="w-full bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase py-4 rounded shadow-2xl cursor-pointer">
                            Pay & Place Order
                        </button>
                    </div>
                </form>

                {{-- Right: Order Summary --}}
                <aside class="admerah-checkout-summary min-w-0 p-6 sm:p-8 rounded-xl bg-obsidian-900 border border-gold-400/25 space-y-6">
                    <h2 class="font-serif text-2xl text-gold-300">Order Summary</h2>

                    <div id="checkout-items" class="divide-y divide-gold-400/15 max-h-80 overflow-y-auto pr-1"></div>

                    <div class="pt-4 border-t border-gold-400/20 space-y-2.5 text-sm">
                        <div class="flex justify-between text-ivory-300">
                            <span>Subtotal</span>
                            <span id="checkout-subtotal">₹0</span>
                        </div>
                        <div class="flex justify-between text-ivory-300">
                            <span>Shipping (Pan-India)</span>
                            <span id="checkout-shipping">₹0</span>
                        </div>
                        <div class="flex justify-between text-xs text-ivory-400">
                            <span>Taxes (GST)</span>
                            <span>Included in price</span>
                        </div>
                        <div class="pt-3 border-t border-gold-400/20 flex justify-between items-baseline">
                            <span class="text-xs tracking-[0.22em] uppercase text-ivory-200 font-semibold">Total Payable (INR)</span>
                            <span id="checkout-total" class="font-serif text-3xl text-gold-300 font-semibold">₹0</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-lg bg-obsidian-950 border border-gold-400/15 text-xs text-ivory-400 space-y-1.5">
                        <p class="text-ivory-200 font-medium">✦ ADMERAH® Buyer Assurance</p>
                        <p>• Dispatched in 1–2 business days · Delivered in 3–7 business days.</p>
                        <p>• 7-day return eligibility & 5–7 business day refunds to original payment source.</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const STORAGE_KEY = 'admerah_bag_v1';
            const formatINR = (n) => '₹' + Number(n).toLocaleString('en-IN');

            let items = [];
            try {
                items = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
            } catch {
                items = [];
            }

            const grid = document.getElementById('checkout-grid');
            const empty = document.getElementById('checkout-empty');
            const confirmed = document.getElementById('checkout-confirmed');
            const list = document.getElementById('checkout-items');

            if (!items.length) {
                grid.classList.add('hidden');
                empty.classList.remove('hidden');
                return;
            }

            const subtotal = items.reduce((sum, i) => sum + Number(i.price) * Number(i.qty), 0);
            const shipping = subtotal >= 1999 ? 0 : 99;
            const total = subtotal + shipping;

            document.getElementById('checkout-subtotal').textContent = formatINR(subtotal);
            document.getElementById('checkout-shipping').textContent = shipping === 0 ? 'Complimentary (₹0)' : formatINR(shipping);
            document.getElementById('checkout-total').textContent = formatINR(total);
            document.getElementById('checkout-items-json').value = JSON.stringify(items);
            document.getElementById('checkout-subtotal-input').value = subtotal;
            document.getElementById('checkout-shipping-input').value = shipping;
            document.getElementById('checkout-total-input').value = total;

            list.innerHTML = items.map((item) => `
                <div class="py-3.5 flex gap-3.5 items-center">
                    <img src="${item.image}" alt="${item.name}" style="width:56px;height:64px;object-fit:cover;flex-shrink:0;" class="rounded border border-gold-400/20 bg-obsidian-950">
                    <div class="flex-1 min-w-0">
                        <p class="font-serif text-base text-ivory-100 truncate">${item.name}</p>
                        <p class="text-xs text-ivory-400">${item.variant} · Qty ${item.qty}</p>
                    </div>
                    <span class="text-sm text-gold-300 font-medium">${formatINR(item.price * item.qty)}</span>
                </div>
            `).join('');

            const form = document.getElementById('checkout-form');
            const errEl = document.getElementById('checkout-error');
            const submitBtn = document.getElementById('checkout-submit-btn');

            const showError = (msg) => {
                errEl.textContent = msg;
                errEl.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Pay & Place Order';
            };

            const showConfirmed = (msg) => {
                localStorage.removeItem(STORAGE_KEY);
                if (window.Admerah) window.Admerah.clear();
                grid.classList.add('hidden');
                document.getElementById('checkout-confirmed-message').textContent = msg;
                confirmed.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                errEl.classList.add('hidden');

                const formData = new FormData(form);
                const paymentMethod = formData.get('payment_method');

                // Cash on Delivery flow
                if (paymentMethod === 'cod') {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Confirming COD Order...';
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            body: formData,
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            showError(data.message || 'Please complete all required fields and accept the policies.');
                            return;
                        }
                        showConfirmed(data.message);
                    } catch {
                        showError('Connection error. Please try again.');
                    }
                    return;
                }

                // Razorpay Standard Web Checkout flow
                if (typeof window.Razorpay === 'undefined') {
                    showError('Razorpay Checkout script failed to load. Please check your internet connection and refresh.');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.textContent = 'Initializing Razorpay...';

                try {
                    // STEP 1: Create Razorpay Order on Backend
                    const orderPayload = {
                        amount: Math.round(total * 100), // paise
                        currency: 'INR',
                        full_name: formData.get('full_name'),
                        email: formData.get('email'),
                        phone: formData.get('phone'),
                        address: formData.get('address'),
                        city: formData.get('city'),
                        state: formData.get('state'),
                        pincode: formData.get('pincode'),
                        subtotal,
                        shipping,
                        total,
                        items,
                    };

                    const createRes = await fetch('/api/create-order', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify(orderPayload),
                    });

                    const orderData = await createRes.json();
                    if (!createRes.ok || !orderData.order_id) {
                        showError(orderData.error || 'Could not initiate Razorpay payment. Please try again.');
                        return;
                    }

                    // STEP 2: Open Razorpay Checkout Modal
                    const options = {
                        key: orderData.key_id || @json($razorpayKeyId ?? ''),
                        amount: orderData.amount,
                        currency: orderData.currency || 'INR',
                        name: 'ADMERAH®',
                        description: 'Luxury Perfumes, Fine Leather & Apparel',
                        order_id: orderData.order_id,
                        prefill: {
                            name: formData.get('full_name') || '',
                            email: formData.get('email') || '',
                            contact: formData.get('phone') || '',
                        },
                        theme: {
                            color: '#D4AF37',
                        },
                        modal: {
                            ondismiss: function () {
                                showError('Payment cancelled. Your bag is saved — you can try again whenever you are ready.');
                            },
                        },
                        handler: async function (response) {
                            submitBtn.textContent = 'Verifying Payment...';
                            try {
                                // STEP 3: Verify Payment Signature on Backend
                                const verifyRes = await fetch('/api/verify-payment', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        Accept: 'application/json',
                                    },
                                    body: JSON.stringify({
                                        razorpay_order_id: response.razorpay_order_id,
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_signature: response.razorpay_signature,
                                    }),
                                });

                                const verifyData = await verifyRes.json();
                                if (!verifyRes.ok || !verifyData.verified) {
                                    showError(verifyData.error || 'Payment verification failed. Please contact admerahcare@gmail.com.');
                                    return;
                                }

                                showConfirmed(verifyData.message);
                            } catch {
                                showError('Unable to verify payment signature right now. Please contact support with Payment ID: ' + response.razorpay_payment_id);
                            }
                        },
                    };

                    const rzp = new window.Razorpay(options);
                    rzp.on('payment.failed', function (response) {
                        const reason = response && response.error && response.error.description
                            ? response.error.description
                            : 'Payment failed. Please try another payment method.';
                        showError('Payment Failed: ' + reason);
                    });

                    rzp.open();
                } catch {
                    showError('Network error while connecting to payment gateway. Please try again.');
                }
            });
        });
    </script>
@endsection
