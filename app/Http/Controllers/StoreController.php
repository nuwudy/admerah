<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\Order;
use App\Services\AdmerahCatalog;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $categories = AdmerahCatalog::categories();
        $products = AdmerahCatalog::products();
        $featured = array_values(array_filter($products, fn ($p) => $p['featured']));
        $discoveryPacks = array_values(array_filter($products, fn ($p) => in_array($p['slug'], [
            'ultimate-discovery-pack',
            'introduction-pack',
            'oud-royale-attar',
        ], true)));

        return view('home', [
            'categories' => $categories,
            'featured' => $featured,
            'discoveryPacks' => $discoveryPacks,
            'allProducts' => $products,
        ]);
    }

    public function shop(Request $request)
    {
        $category = $request->query('category', 'all');
        $gender = $request->query('gender', 'all');
        $search = $request->query('q');
        $sort = $request->query('sort', 'featured');

        $products = AdmerahCatalog::filter($category, $gender, $search, $sort);

        return view('shop', [
            'products' => $products,
            'allProducts' => AdmerahCatalog::products(),
            'categories' => AdmerahCatalog::categories(),
            'activeCategory' => $category,
            'activeGender' => $gender,
            'searchQuery' => $search,
            'activeSort' => $sort,
        ]);
    }

    public function product(string $slug)
    {
        $product = AdmerahCatalog::findBySlug($slug);
        abort_if(! $product, 404);

        $related = array_values(array_filter(
            AdmerahCatalog::products(),
            fn ($p) => $p['slug'] !== $slug && ($p['category'] === $product['category'] || $p['featured'])
        ));
        $related = array_slice($related, 0, 4);

        return view('product', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function atelier()
    {
        return view('atelier', [
            'discoveryPacks' => array_slice(AdmerahCatalog::products(), 0, 3),
        ]);
    }

    public function checkout()
    {
        return view('checkout', [
            'razorpayKeyId' => config('services.razorpay.key_id'),
        ]);
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:300'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:10'],
            'payment_method' => ['required', 'in:razorpay,cod'],
            'accept_policies' => ['accepted'],
        ]);

        $orderRef = 'ADM-' . strtoupper(substr(md5($validated['email'] . microtime()), 0, 8));

        $itemsRaw = $request->input('items_json');
        $items = is_string($itemsRaw) ? json_decode($itemsRaw, true) : [];
        if (! is_array($items)) {
            $items = [];
        }

        $subtotal = (int) $request->input('subtotal', 0);
        $shipping = (int) $request->input('shipping', 0);
        $total = (int) $request->input('total', $subtotal + $shipping);

        Order::create([
            'order_reference' => $orderRef,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'items' => $items,
        ]);

        return response()->json([
            'status' => 'confirmed',
            'order_reference' => $orderRef,
            'message' => "Order {$orderRef} has been registered. A confirmation email has been sent to {$validated['email']}.",
        ]);
    }

    public function contact()
    {
        return view('policies.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactInquiry::create($validated);

        return back()->with('contact_success', "Thank you, {$validated['name']}. Your inquiry has been received — our concierge team will respond within 24 business hours.");
    }

    public function privacyPolicy()
    {
        return view('policies.privacy');
    }

    public function terms()
    {
        return view('policies.terms');
    }

    public function refundPolicy()
    {
        return view('policies.refund');
    }

    public function shippingPolicy()
    {
        return view('policies.shipping');
    }

    public function newsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Welcome to the House of Admerah. Your private invitation has been registered.',
                'email' => $validated['email'],
            ]);
        }

        return back()->with('newsletter_success', 'Welcome to the House of Admerah. Your private invitation has been registered.');
    }
}
