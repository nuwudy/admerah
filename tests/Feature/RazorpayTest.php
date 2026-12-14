<?php

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('create-order validates minimum amount of 100 paise', function () {
    $this->postJson('/api/create-order', [
        'amount' => 50,
        'currency' => 'INR',
    ])->assertStatus(400)->assertJsonStructure(['error']);
});

test('create-order returns 401 when credentials are missing', function () {
    config()->set('services.razorpay.key_id', '');
    config()->set('services.razorpay.key_secret', '');

    $this->postJson('/api/create-order', [
        'amount' => 78600,
        'currency' => 'INR',
    ])->assertStatus(401);
});

test('verify-payment returns 400 when required fields are missing', function () {
    $this->postJson('/api/verify-payment', [
        'razorpay_order_id' => 'order_test_123',
    ])->assertStatus(400)->assertJson(['verified' => false]);
});

test('verify-payment returns 400 on signature mismatch and does not mark order paid', function () {
    config()->set('services.razorpay.key_secret', 'test_secret_key');

    $order = Order::create([
        'order_reference' => 'ADM-TEST0001',
        'full_name' => 'Test Buyer',
        'email' => 'buyer@example.com',
        'phone' => '+919495249224',
        'address' => 'Memon Mohalla',
        'city' => 'Kochi',
        'state' => 'Kerala',
        'pincode' => '682002',
        'payment_method' => 'razorpay',
        'razorpay_order_id' => 'order_mismatch_123',
        'status' => 'pending',
        'subtotal' => 786,
        'shipping' => 99,
        'total' => 885,
    ]);

    $this->postJson('/api/verify-payment', [
        'razorpay_order_id' => 'order_mismatch_123',
        'razorpay_payment_id' => 'pay_fake_456',
        'razorpay_signature' => 'invalid_signature_value',
    ])->assertStatus(400)->assertJson(['verified' => false]);

    expect($order->fresh()->status)->toBe('pending');
});

test('verify-payment succeeds with valid HMAC-SHA256 signature and marks order paid', function () {
    $secret = 'test_secret_key';
    config()->set('services.razorpay.key_secret', $secret);

    $orderId = 'order_valid_123';
    $paymentId = 'pay_valid_456';
    $validSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

    $order = Order::create([
        'order_reference' => 'ADM-TEST0002',
        'full_name' => 'Test Buyer',
        'email' => 'buyer@example.com',
        'phone' => '+919495249224',
        'address' => 'Memon Mohalla',
        'city' => 'Kochi',
        'state' => 'Kerala',
        'pincode' => '682002',
        'payment_method' => 'razorpay',
        'razorpay_order_id' => $orderId,
        'status' => 'pending',
        'subtotal' => 786,
        'shipping' => 99,
        'total' => 885,
    ]);

    $this->postJson('/api/verify-payment', [
        'razorpay_order_id' => $orderId,
        'razorpay_payment_id' => $paymentId,
        'razorpay_signature' => $validSignature,
    ])->assertStatus(200)->assertJson([
        'verified' => true,
        'status' => 'paid',
        'order_id' => $orderId,
        'payment_id' => $paymentId,
        'order_reference' => 'ADM-TEST0002',
    ]);

    $fresh = $order->fresh();
    expect($fresh->status)->toBe('paid');
    expect($fresh->razorpay_payment_id)->toBe($paymentId);
});

test('checkout page includes razorpay checkout script and never exposes secret key', function () {
    $response = $this->get('/checkout')->assertStatus(200);
    $response->assertSee('https://checkout.razorpay.com/v1/checkout.js');
    $response->assertDontSee(config('services.razorpay.key_secret'));
});
