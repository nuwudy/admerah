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
});

test('newsletter subscription accepts valid email', function () {
    $response = $this->postJson('/newsletter', [
        'email' => 'vip@admerah.com',
    ]);

    $response->assertStatus(200)->assertJson([
        'email' => 'vip@admerah.com',
    ]);
});
