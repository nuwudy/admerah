<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'subtitle',
        'category',
        'category_label',
        'gender',
        'price',
        'compare_price',
        'stock',
        'badge',
        'featured',
        'bestseller',
        'is_active',
        'image',
        'gallery',
        'variants',
        'short_description',
        'details',
        'notes',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'bestseller' => 'boolean',
        'is_active' => 'boolean',
        'gallery' => 'array',
        'variants' => 'array',
        'details' => 'array',
        'notes' => 'array',
    ];

    public static function categoryLabelFor(string $category): string
    {
        return match ($category) {
            'fragrances' => 'Perfumes & Attars',
            'wallets' => 'Leather Wallets',
            'bags' => 'Leather Bags',
            'apparel' => 'Luxury Apparel',
            default => ucfirst($category),
        };
    }

    public function toCatalogArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'subtitle' => $this->subtitle ?? '',
            'category' => $this->category,
            'category_label' => $this->category_label,
            'gender' => $this->gender,
            'price' => (int) $this->price,
            'compare_price' => $this->compare_price ? (int) $this->compare_price : null,
            'stock' => (int) $this->stock,
            'badge' => $this->badge,
            'featured' => (bool) $this->featured,
            'bestseller' => (bool) $this->bestseller,
            'image' => $this->image,
            'gallery' => ! empty($this->gallery) ? $this->gallery : [$this->image],
            'variants' => ! empty($this->variants) ? $this->variants : ['Standard'],
            'short_description' => $this->short_description,
            'details' => $this->details ?? [],
            'notes' => $this->notes,
        ];
    }
}
