<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Order;
use App\Models\Product;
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
        $orders = Order::latest()->take(8)->get();
        $recentProducts = Product::latest('id')->take(6)->get();

        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::sum('total'),
            'total_inquiries' => ContactInquiry::count(),
            'total_products' => Product::count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'orders' => $orders,
            'recentProducts' => $recentProducts,
        ]);
    }

    public function orders()
    {
        return view('admin.orders', [
            'orders' => Order::latest()->get(),
        ]);
    }

    public function inquiries()
    {
        return view('admin.inquiries', [
            'inquiries' => ContactInquiry::latest()->get(),
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,confirmed,dispatched,delivered,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('admin_status', "Order {$order->order_reference} updated to " . ucfirst($validated['status']) . '.');
    }
}
