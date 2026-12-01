<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'price_500g',
        'price_1kg',
        'stock',
        'origin',
        'roast_level',
        'image',
        'featured',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'price' => 'integer',
        'price_500g' => 'integer',
        'price_1kg' => 'integer',
        'stock' => 'integer',
    ];

    public function getPriceRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function priceForWeight(string $weight): int
    {
        return $weight === '1kg'
            ? (int) ($this->price_1kg ?? $this->price)
            : (int) ($this->price_500g ?? $this->price);
    }

    public function rupiahForWeight(string $weight): string
    {
        return 'Rp ' . number_format($this->priceForWeight($weight), 0, ',', '.');
    }
}
