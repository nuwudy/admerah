<?php

namespace App\Http\Controllers;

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
