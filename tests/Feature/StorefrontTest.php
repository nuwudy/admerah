<?php

test('admerah storefront pages render successfully', function () {
    $this->get('/')->assertStatus(200)->assertSee('ADMERAH');
    $this->get('/collections')->assertStatus(200)->assertSee('All Collections');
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
    $this->get('/contact')->assertStatus(200)->assertSee('Contact Us')->assertSee('care@admerah.com')->assertSee('94952 49224')->assertSee('Memon Mohalla');
    $this->get('/checkout')->assertStatus(200)->assertSee('Complete Your Order')->assertSee('Razorpay');
});

test('contact form and checkout submission work cleanly', function () {
    $this->post('/contact', [
        'name' => 'Aarav Sharma',
        'email' => 'aarav@example.com',
        'phone' => '+919876543210',
        'subject' => 'Order Inquiry',
        'message' => 'Hello, I have a question about the Ultimate Discovery Pack.',
    ])->assertRedirect()->assertSessionHas('contact_success');

    $this->postJson('/checkout', [
        'full_name' => 'Aarav Sharma',
        'email' => 'aarav@example.com',
        'phone' => '+919876543210',
        'address' => '12 MG Road',
        'city' => 'Bengaluru',
        'state' => 'Karnataka',
        'pincode' => '560001',
        'payment_method' => 'razorpay',
        'accept_policies' => '1',
    ])->assertStatus(200)->assertJson(['status' => 'confirmed']);
});

test('newsletter subscription accepts valid email', function () {
    $response = $this->postJson('/newsletter', [
        'email' => 'vip@admerah.com',
    ]);

    $response->assertStatus(200)->assertJson([
        'email' => 'vip@admerah.com',
    ]);
});
