<?php

use App\Models\Product;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

test('admerah storefront pages render successfully', function () {
    $this->get('/')->assertStatus(200)->assertSee('ADMERAH');
    $this->get('/collections')->assertStatus(200)->assertSee('All Collections')->assertSee('YOUR BASKET');
    $this->get('/store')->assertStatus(200)->assertSee('All Collections')->assertSee('Swipe Right to Basket');
    $this->get('/collections?category=fragrances')->assertStatus(200)->assertSee('Ultimate Discovery Pack');
    $this->get('/collections?gender=men')->assertStatus(200)->assertSee('Sovereign Full-Grain Bifold Wallet');
    $this->get('/collections?gender=women')->assertStatus(200)->assertSee('Monarch Structured Leather Tote');
    $this->get('/product/ultimate-discovery-pack')->assertStatus(200)->assertSee('786');
    $this->get('/product/introduction-pack')->assertStatus(200)->assertSee('313');
    $this->get('/atelier')->assertStatus(200)->assertSee('The House of ADMERAH');
    $this->get('/about')->assertStatus(200)->assertSee('The House of ADMERAH');
});

test('razorpay compliance and checkout pages render successfully', function () {
    $this->get('/privacy-policy')->assertStatus(200)->assertSee('Privacy Policy')->assertSee('Razorpay');
    $this->get('/terms-and-conditions')->assertStatus(200)->assertSee('Terms')->assertSee('Indian Rupees');
    $this->get('/refund-policy')->assertStatus(200)->assertSee('5–7 Business Days');
    $this->get('/shipping-policy')->assertStatus(200)->assertSee('3–7 Business Days');
    $this->get('/contact')->assertStatus(200)->assertSee('Contact Us')->assertSee('admerahcare@gmail.com')->assertSee('94952 49224')->assertSee('Memon Mohalla');
    $this->get('/checkout')->assertStatus(200)->assertSee('Complete Your Order')->assertSee('Razorpay');
});

test('contact form and checkout submission persist to database', function () {
    $this->post('/contact', [
        'name' => 'Aarav Sharma',
        'email' => 'aarav@example.com',
        'phone' => '+919495249224',
        'subject' => 'Order Inquiry',
        'message' => 'Hello, I have a question about the Ultimate Discovery Pack.',
    ])->assertRedirect()->assertSessionHas('contact_success');

    $this->assertDatabaseHas('contact_inquiries', [
        'email' => 'aarav@example.com',
        'subject' => 'Order Inquiry',
    ]);

    $this->postJson('/checkout', [
        'full_name' => 'Aarav Sharma',
        'email' => 'aarav@example.com',
        'phone' => '+919495249224',
        'address' => 'Memon Mohalla',
        'city' => 'Kochi',
        'state' => 'Kerala',
        'pincode' => '682002',
        'payment_method' => 'razorpay',
        'accept_policies' => '1',
        'subtotal' => 786,
        'shipping' => 99,
        'total' => 885,
    ])->assertStatus(200)->assertJson(['status' => 'confirmed']);

    $this->assertDatabaseHas('orders', [
        'email' => 'aarav@example.com',
        'city' => 'Kochi',
        'total' => 885,
    ]);
});

test('admin login and dashboard work with seeded credentials', function () {
    $this->seed(AdminUserSeeder::class);

    $this->get('/admin')->assertRedirect('/login');
    $this->get('/admin/login')->assertStatus(200)->assertSee('Admin Portal');

    $this->post('/admin/login', [
        'email' => 'admerahcare@gmail.com',
        'password' => 'Amter224',
    ])->assertRedirect('/admin');

    $this->get('/admin')->assertStatus(200)->assertSee('Commerce Overview')->assertSee('admerahcare@gmail.com');
    $this->get('/admin/products')->assertStatus(200)->assertSee('Product Catalog');
    $this->get('/admin/products/create')->assertStatus(200)->assertSee('Upload New Product');
    $this->get('/admin/orders')->assertStatus(200)->assertSee('Orders Management');
    $this->get('/admin/inquiries')->assertStatus(200)->assertSee('Concierge Inquiries');
});

test('admin can upload, edit, and delete products that appear on the storefront', function () {
    $this->seed(AdminUserSeeder::class);
    $this->seed(ProductSeeder::class);

    $this->post('/admin/login', [
        'email' => 'admerahcare@gmail.com',
        'password' => 'Amter224',
    ])->assertRedirect('/admin');

    $image = UploadedFile::fake()->image('kashmiri-saffron.jpg', 600, 600);

    $this->post('/admin/products', [
        'name' => 'Kashmiri Saffron Reserve',
        'subtitle' => '12ml Pure Concentrated Attar',
        'category' => 'fragrances',
        'gender' => 'unisex',
        'price' => 1850,
        'compare_price' => 2200,
        'stock' => 15,
        'badge' => 'Limited Edition',
        'short_description' => 'Hand-blended Kashmiri saffron and aged oud.',
        'variants_text' => '6ml, 12ml',
        'notes_top' => 'Saffron, Cardamom',
        'notes_heart' => 'Aged Oud',
        'notes_base' => 'Sandalwood, Amber',
        'details_text' => "Volume: 12ml\nConcentration: Pure Oil",
        'is_active' => '1',
        'featured' => '1',
        'image_file' => $image,
    ])->assertRedirect('/admin/products');

    $product = Product::where('slug', 'kashmiri-saffron-reserve')->firstOrFail();

    // Appears immediately on storefront collections & product page
    $this->get('/collections')->assertStatus(200)->assertSee('Kashmiri Saffron Reserve');
    $this->get('/product/' . $product->slug)->assertStatus(200)->assertSee('1,850')->assertSee('Saffron, Cardamom');

    // Edit product
    $this->put('/admin/products/' . $product->id, [
        'name' => 'Kashmiri Saffron Reserve Gold',
        'subtitle' => '12ml Pure Concentrated Attar',
        'category' => 'fragrances',
        'gender' => 'unisex',
        'price' => 1950,
        'stock' => 20,
        'short_description' => 'Updated description.',
        'is_active' => '1',
    ])->assertRedirect('/admin/products');

    $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 1950]);

    // Delete product and clean up test uploaded file
    $uploadedFile = public_path(ltrim($product->image, '/'));
    $this->delete('/admin/products/' . $product->id)->assertRedirect('/admin/products');
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
    if (file_exists($uploadedFile)) {
        @unlink($uploadedFile);
    }
});

test('newsletter subscription accepts valid email', function () {
    $response = $this->postJson('/newsletter', [
        'email' => 'vip@admerah.com',
    ]);

    $response->assertStatus(200)->assertJson([
        'email' => 'vip@admerah.com',
    ]);
});
