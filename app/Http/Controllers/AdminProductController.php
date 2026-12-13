<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category') && $request->query('category') !== 'all') {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('subtitle', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        $products = $query->latest('id')->get();

        return view('admin.products.index', [
            'products' => $products,
            'activeCategory' => $request->query('category', 'all'),
            'searchQuery' => $request->query('q', ''),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product([
                'category' => 'fragrances',
                'gender' => 'unisex',
                'stock' => 25,
                'is_active' => true,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request, false);
        $data = $this->buildPayload($request, $validated);

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('admin_status', "Product \"{$product->name}\" uploaded and published to the storefront.");
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, true);
        $data = $this->buildPayload($request, $validated, $product);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('admin_status', "Product \"{$product->name}\" updated successfully.");
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('admin_status', "Product \"{$name}\" removed from the catalog.");
    }

    private function validateProduct(Request $request, bool $isEdit): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'in:fragrances,wallets,bags,apparel'],
            'gender' => ['required', 'in:men,women,unisex'],
            'price' => ['required', 'integer', 'min:1'],
            'compare_price' => ['nullable', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:2000'],
            'variants_text' => ['nullable', 'string', 'max:500'],
            'notes_top' => ['nullable', 'string', 'max:250'],
            'notes_heart' => ['nullable', 'string', 'max:250'],
            'notes_base' => ['nullable', 'string', 'max:250'],
            'details_text' => ['nullable', 'string', 'max:2000'],
            'image_file' => [$isEdit ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function buildPayload(Request $request, array $validated, ?Product $existing = null): array
    {
        $slug = $existing ? $existing->slug : $this->uniqueSlug($validated['name']);
        $imagePath = $existing ? $existing->image : '/images/signature-perfume.jpg';
        $gallery = $existing && is_array($existing->gallery) ? $existing->gallery : [];

        if ($request->hasFile('image_file')) {
            $imagePath = $this->saveUploadedImage($request->file('image_file'), $slug);
            array_unshift($gallery, $imagePath);
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $index => $file) {
                if ($file) {
                    $gallery[] = $this->saveUploadedImage($file, "{$slug}-g{$index}");
                }
            }
        }

        $gallery = array_values(array_unique(array_filter($gallery)));
        if (empty($gallery)) {
            $gallery = [$imagePath];
        }

        $variants = collect(explode(',', (string) ($validated['variants_text'] ?? '')))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();

        $notes = null;
        if (! empty($validated['notes_top']) || ! empty($validated['notes_heart']) || ! empty($validated['notes_base'])) {
            $notes = array_filter([
                'Top' => trim((string) ($validated['notes_top'] ?? '')),
                'Heart' => trim((string) ($validated['notes_heart'] ?? '')),
                'Base' => trim((string) ($validated['notes_base'] ?? '')),
            ]);
        }

        $details = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) ($validated['details_text'] ?? '')) as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }
            [$k, $v] = array_map('trim', explode(':', $line, 2));
            if ($k !== '' && $v !== '') {
                $details[$k] = $v;
            }
        }

        return [
            'slug' => $slug,
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'],
            'category_label' => Product::categoryLabelFor($validated['category']),
            'gender' => $validated['gender'],
            'price' => (int) $validated['price'],
            'compare_price' => ! empty($validated['compare_price']) ? (int) $validated['compare_price'] : null,
            'stock' => (int) $validated['stock'],
            'badge' => $validated['badge'] ?? null,
            'featured' => $request->boolean('featured'),
            'bestseller' => $request->boolean('bestseller'),
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
            'gallery' => $gallery,
            'variants' => ! empty($variants) ? $variants : ['Standard'],
            'short_description' => $validated['short_description'],
            'details' => $details,
            'notes' => $notes,
        ];
    }

    private function saveUploadedImage($file, string $prefix): string
    {
        $dir = public_path('uploads/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::slug($prefix) . '-' . time() . '-' . Str::random(5) . '.' . $ext;
        $file->move($dir, $filename);

        return '/uploads/products/' . $filename;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
