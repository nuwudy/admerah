<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Order;
use App\Services\AdmerahCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Invalid admin email or password.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $orders = Order::latest()->take(25)->get();
        $inquiries = ContactInquiry::latest()->take(25)->get();
        $products = AdmerahCatalog::products();

        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::sum('total'),
            'total_inquiries' => ContactInquiry::count(),
            'total_products' => count($products),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'orders' => $orders,
            'inquiries' => $inquiries,
            'products' => $products,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,dispatched,delivered,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('admin_status', "Order {$order->order_reference} updated to " . ucfirst($validated['status']) . '.');
    }
}
