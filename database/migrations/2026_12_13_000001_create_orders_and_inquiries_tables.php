<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_reference')->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('address');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('pincode', 15);
            $table->string('payment_method', 30)->default('razorpay');
            $table->string('status', 30)->default('pending');
            $table->integer('subtotal')->default(0);
            $table->integer('shipping')->default(0);
            $table->integer('total')->default(0);
            $table->json('items')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
        Schema::dropIfExists('orders');
    }
};
