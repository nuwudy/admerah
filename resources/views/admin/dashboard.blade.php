@extends('layouts.app')

@section('title', 'Admin Dashboard — ADMERAH®')

@section('content')
    <section class="bg-obsidian-900 border-b border-gold-400/20 py-10 admerah-wave-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] tracking-[0.3em] uppercase text-gold-400">ADMERAH® Management</p>
                <h1 class="mt-1 font-serif text-3xl sm:text-4xl text-ivory-100">Admin Dashboard</h1>
                <p class="text-xs text-ivory-400 mt-1">Signed in as <span class="text-gold-300">{{ auth()->user()->email }}</span></p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="border border-gold-400/35 hover:border-gold-300 text-ivory-200 hover:text-gold-200 text-xs tracking-[0.18em] uppercase px-5 py-2.5 rounded transition">
                    View Storefront
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.18em] uppercase px-5 py-2.5 rounded cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="py-12 bg-obsidian-950 min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            @if (session('admin_status'))
                <div class="p-4 rounded-lg bg-gold-400/15 border border-gold-400/40 text-sm text-gold-200">
                    ✦ {{ session('admin_status') }}
                </div>
            @endif

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
                    <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Total Orders</p>
                    <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
                    <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Order Volume (INR)</p>
                    <p class="mt-2 font-serif text-4xl text-gold-300">₹{{ number_format($stats['total_revenue']) }}</p>
                </div>
                <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
                    <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Concierge Inquiries</p>
                    <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_inquiries'] }}</p>
                </div>
                <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
                    <p class="text-[11px] tracking-[0.22em] uppercase text-ivory-400">Catalog Products</p>
                    <p class="mt-2 font-serif text-4xl text-gold-300">{{ $stats['total_products'] }}</p>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
                <div class="px-6 py-4 border-b border-gold-400/15 flex items-center justify-between">
                    <h2 class="font-serif text-2xl text-gold-300">Recent Orders</h2>
                    <span class="text-xs text-ivory-400">Latest {{ $orders->count() }} orders</span>
                </div>

                @if ($orders->isEmpty())
                    <div class="p-10 text-center text-sm text-ivory-400">
                        No orders yet. Orders placed via <a href="{{ route('checkout') }}" class="text-gold-300 underline">/checkout</a> will appear here automatically.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-obsidian-950/70 text-[11px] tracking-[0.18em] uppercase text-ivory-400 border-b border-gold-400/15">
                                <tr>
                                    <th class="px-6 py-3.5">Ref</th>
                                    <th class="px-6 py-3.5">Customer</th>
                                    <th class="px-6 py-3.5">City / PIN</th>
                                    <th class="px-6 py-3.5">Payment</th>
                                    <th class="px-6 py-3.5">Total</th>
                                    <th class="px-6 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gold-400/10">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-obsidian-950/40">
                                        <td class="px-6 py-4 font-mono text-xs text-gold-300">{{ $order->order_reference }}</td>
                                        <td class="px-6 py-4">
                                            <p class="text-ivory-100 font-medium">{{ $order->full_name }}</p>
                                            <p class="text-xs text-ivory-400">{{ $order->email }} · {{ $order->phone }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-ivory-300">{{ $order->city }}, {{ $order->state }} ({{ $order->pincode }})</td>
                                        <td class="px-6 py-4 text-xs uppercase tracking-wider text-ivory-300">{{ $order->payment_method }}</td>
                                        <td class="px-6 py-4 font-serif text-lg text-gold-300">₹{{ number_format($order->total) }}</td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="bg-obsidian-950 border border-gold-400/25 text-xs text-ivory-200 rounded px-2.5 py-1.5 focus:border-gold-400 focus:outline-none">
                                                    @foreach (['pending', 'confirmed', 'dispatched', 'delivered', 'cancelled'] as $st)
                                                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Recent Concierge Inquiries --}}
            <div class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
                <div class="px-6 py-4 border-b border-gold-400/15 flex items-center justify-between">
                    <h2 class="font-serif text-2xl text-gold-300">Concierge Inquiries</h2>
                    <span class="text-xs text-ivory-400">From /contact</span>
                </div>

                @if ($inquiries->isEmpty())
                    <div class="p-10 text-center text-sm text-ivory-400">
                        No inquiries yet. Messages submitted on <a href="{{ route('contact') }}" class="text-gold-300 underline">/contact</a> will appear here.
                    </div>
                @else
                    <div class="divide-y divide-gold-400/10">
                        @foreach ($inquiries as $inq)
                            <div class="p-6 space-y-1.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-medium text-ivory-100">{{ $inq->subject }}</p>
                                    <span class="text-xs text-ivory-400">{{ $inq->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                <p class="text-xs text-gold-300">{{ $inq->name }} · {{ $inq->email }} {{ $inq->phone ? '· ' . $inq->phone : '' }}</p>
                                <p class="text-sm text-ivory-300 pt-1">{{ $inq->message }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Razorpay Compliance Quick Check --}}
            <div class="p-6 rounded-xl bg-obsidian-900 border border-gold-400/20">
                <h2 class="font-serif text-2xl text-gold-300 mb-4">Razorpay Compliance Pages</h2>
                <div class="flex flex-wrap gap-3 text-xs tracking-wider uppercase">
                    <a href="{{ route('policy.privacy') }}" target="_blank" class="px-4 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Privacy Policy ↗</a>
                    <a href="{{ route('policy.terms') }}" target="_blank" class="px-4 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Terms & Conditions ↗</a>
                    <a href="{{ route('policy.refund') }}" target="_blank" class="px-4 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Cancellation & Refunds ↗</a>
                    <a href="{{ route('policy.shipping') }}" target="_blank" class="px-4 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Shipping & Delivery ↗</a>
                    <a href="{{ route('contact') }}" target="_blank" class="px-4 py-2 rounded border border-gold-400/25 text-ivory-200 hover:border-gold-400 hover:text-gold-300 transition">Contact Us ↗</a>
                </div>
            </div>
        </div>
    </section>
@endsection
