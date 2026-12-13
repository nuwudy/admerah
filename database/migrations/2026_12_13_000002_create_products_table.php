<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('category', 50)->index();
            $table->string('category_label', 80);
            $table->string('gender', 20)->default('unisex')->index();
            $table->integer('price');
            $table->integer('compare_price')->nullable();
            $table->integer('stock')->default(25);
            $table->string('badge', 60)->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('bestseller')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('image');
            $table->json('gallery')->nullable();
            $table->json('variants')->nullable();
            $table->text('short_description');
            $table->json('details')->nullable();
            $table->json('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
