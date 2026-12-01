<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@kopi.test'],
            [
                'name' => 'Admin Kopi Nusantara',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@kopi.test'],
            [
                'name' => 'Customer Kopi',
                'password' => bcrypt('customer123'),
                'role' => 'customer',
            ]
        );

        $products = [
            [
                'name' => 'Robusta Toraja',
                'slug' => 'robusta-toraja',
                'description' => 'Kopi Robusta dengan aroma herbal dan tubuh yang kuat cocok untuk espresso.',
                'price' => 76000,
                'price_500g' => 76000,
                'price_1kg' => 140000,
                'stock' => 30,
                'origin' => 'Toraja',
                'roast_level' => 'Dark Roast',
                'image' => '/images/products/robusta-toraja.jpg',
                'featured' => true,
            ],
            [
                'name' => 'Luwak Premium',
                'slug' => 'luwak-premium',
                'description' => 'Kopi premium dengan cita rasa halus, lembut, dan aroma floral yang elegan.',
                'price' => 140000,
                'price_500g' => 140000,
                'price_1kg' => 260000,
                'stock' => 18,
                'origin' => 'Java',
                'roast_level' => 'Light Roast',
                'image' => '/images/products/luwak-premium.jpg',
                'featured' => true,
            ],
            [
                'name' => 'Aceh Gayo',
                'slug' => 'aceh-gayo',
                'description' => 'Biji kopi Gayo yang kaya rasa manis dan asam berimbang dengan aroma buah.',
                'price' => 98000,
                'price_500g' => 98000,
                'price_1kg' => 180000,
                'stock' => 22,
                'origin' => 'Aceh',
                'roast_level' => 'Medium Roast',
                'image' => '/images/products/aceh-gayo.jpg',
                'featured' => true,
            ],
            [
                'name' => 'Arabica Sumatra',
                'slug' => 'arabica-sumatra',
                'description' => 'Biji kopi Arabica dari Sumatra dengan rasa cokelat, nutty, dan body yang lembut.',
                'price' => 85000,
                'price_500g' => 85000,
                'price_1kg' => 155000,
                'stock' => 25,
                'origin' => 'Sumatra',
                'roast_level' => 'Medium Roast',
                'image' => '/images/products/arabica-sumatra.jpg',
                'featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
