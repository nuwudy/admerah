@extends('layouts.admin')

@section('title', 'Orders — ADMERAH® Commerce Studio')
@section('page_title', 'Orders Management')

@section('content')
    <div class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
        @if ($orders->isEmpty())
            <div class="p-14 text-center space-y-3">
                <p class="font-serif text-2xl text-ivory-200">No orders yet</p>
                <p class="text-sm text-ivory-400">Customer orders placed through <a href="{{ route('checkout') }}" class="text-gold-300 underline">/checkout</a> will appear here automatically.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-obsidian-950/75 text-[11px] tracking-[0.18em] uppercase text-ivory-400 border-b border-gold-400/15">
                        <tr>
                            <th class="px-6 py-3.5">Order Ref</th>
                            <th class="px-6 py-3.5">Customer & Shipping</th>
                            <th class="px-6 py-3.5">Items</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Total</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gold-400/10">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-obsidian-950/40 align-top">
                                <td class="px-6 py-4">
                                    <p class="font-mono text-xs text-gold-300">{{ $order->order_reference }}</p>
                                    <p class="text-[11px] text-ivory-400 mt-1">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-ivory-100">{{ $order->full_name }}</p>
                                    <p class="text-xs text-ivory-400">{{ $order->email }} · {{ $order->phone }}</p>
                                    <p class="text-xs text-ivory-300 mt-1">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} — {{ $order->pincode }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-ivory-300 space-y-1">
                                    @if (is_array($order->items) && count($order->items))
                                        @foreach ($order->items as $it)
                                            <p>• {{ $it['name'] ?? 'Item' }} ({{ $it['variant'] ?? 'Std' }}) × {{ $it['qty'] ?? 1 }}</p>
                                        @endforeach
                                    @else
                                        <span class="text-ivory-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs uppercase tracking-wider text-ivory-300">{{ $order->payment_method }}</td>
                                <td class="px-6 py-4 font-serif text-lg text-gold-300">₹{{ number_format($order->total) }}</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="bg-obsidian-950 border border-gold-400/25 text-xs text-ivory-200 rounded px-2.5 py-1.5 focus:border-gold-400 focus:outline-none">
                                            @foreach (['pending', 'paid', 'confirmed', 'dispatched', 'delivered', 'cancelled'] as $st)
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
@endsection
