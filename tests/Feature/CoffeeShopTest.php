<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoffeeShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_storefront(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kopi Nusantara');
    }

    public function test_admin_has_access_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Coffee',
            'email' => 'admin@kopi.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200);
    }

    public function test_admin_can_edit_manual_total_sales_value(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Coffee',
            'email' => 'admin.sales@kopi.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('/admin/total-sales', [
                'total_sales' => 0,
            ])
            ->assertRedirect('/admin');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Rp 0');

        $this->actingAs($admin)
            ->post('/admin/total-sales', [
                'total_sales' => 250000,
            ])
            ->assertRedirect('/admin');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Rp 250.000');
    }

    public function test_admin_total_sales_counts_only_paid_orders(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Coffee',
            'email' => 'admin.paid@kopi.test',
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'name' => 'Customer Kopi',
            'email' => 'customer.paid@kopi.test',
            'role' => 'customer',
        ]);

        \App\Models\Order::create([
            'user_id' => $customer->id,
            'total' => 80000,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'bank_transfer',
            'shipping_address' => 'Jl. Mawar 1',
        ]);

        \App\Models\Order::create([
            'user_id' => $customer->id,
            'total' => 250000,
            'status' => 'paid',
            'payment_status' => 'paid',
            'payment_method' => 'bank_transfer',
            'shipping_address' => 'Jl. Mawar 2',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Rp 250.000');
    }

    public function test_admin_can_create_and_store_a_new_product(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Coffee',
            'email' => 'admin.create@kopi.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post('/admin/products', [
                'name' => 'Kopi Test Produk Baru',
                'description' => 'Deskripsi produk baru untuk pengujian.',
                'price' => 125000,
                'price_500g' => 125000,
                'price_1kg' => 220000,
                'stock' => 12,
                'origin' => 'Aceh',
                'roast_level' => 'Medium Roast',
                'image_url' => 'https://example.com/kopi-baru.jpg',
                'featured' => 1,
            ])
            ->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', [
            'name' => 'Kopi Test Produk Baru',
            'slug' => 'kopi-test-produk-baru',
            'price' => 125000,
            'stock' => 12,
        ]);

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Kopi Test Produk Baru');
    }

    public function test_customer_weight_choice_is_saved_in_cart_and_order(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::where('name', 'Robusta Toraja')->firstOrFail();
        $product->update([
            'price_500g' => 76000,
            'price_1kg' => 140000,
        ]);

        $customer = User::factory()->create([
            'name' => 'Customer Berat',
            'email' => 'customer.weight@kopi.test',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)->post('/cart/add/' . $product->id, [
            'weight' => '1kg',
            'quantity' => 2,
        ])->assertRedirect('/cart');

        $this->actingAs($customer)->get('/cart')
            ->assertStatus(200)
            ->assertSee('1 kilogram (1Kg)')
            ->assertSee('Rp 140.000');

        $this->actingAs($customer)->post('/checkout', [
            'shipping_address' => 'Jl. Kopi Nusantara No. 12, Bandung',
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'weight' => '1kg',
            'quantity' => 2,
            'price' => 140000,
        ]);
    }

    public function test_duplicate_product_names_get_unique_slugs(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Coffee',
            'email' => 'admin.duplicate@kopi.test',
            'role' => 'admin',
        ]);

        foreach ([1, 2] as $number) {
            $this->actingAs($admin)
                ->post('/admin/products', [
                    'name' => 'Kopi Gayo Sama',
                    'description' => 'Deskripsi produk duplikat.',
                    'price' => 100000,
                    'price_500g' => 100000,
                    'price_1kg' => 180000,
                    'stock' => 5,
                    'origin' => 'Aceh',
                    'roast_level' => 'Medium Roast',
                    'image_url' => 'https://example.com/kopi-gayo.jpg',
                ])
                ->assertRedirect('/admin/products');
        }

        $this->assertDatabaseHas('products', ['slug' => 'kopi-gayo-sama']);
        $this->assertDatabaseHas('products', ['slug' => 'kopi-gayo-sama-2']);
    }

    public function test_customer_can_search_products_on_shop_page(): void
    {
        Product::factory()->create([
            'name' => 'Aceh Gayo',
            'slug' => 'aceh-gayo',
            'origin' => 'Aceh',
            'featured' => true,
        ]);

        Product::factory()->create([
            'name' => 'Robusta Toraja',
            'slug' => 'robusta-toraja',
            'origin' => 'Toraja',
            'featured' => true,
        ]);

        $this->get('/shop?search=aceh')
            ->assertStatus(200)
            ->assertSee('Aceh Gayo')
            ->assertDontSee('Robusta Toraja');
    }

    public function test_customer_can_checkout_and_pay_for_order(): void
    {
        $this->seed(DatabaseSeeder::class);
        $customer = User::factory()->create([
            'name' => 'Customer Kopi',
            'email' => 'customer.checkout@kopi.test',
            'role' => 'customer',
        ]);

        $product = Product::factory()->create([
            'name' => 'Kopi Java',
            'slug' => 'kopi-java',
            'price' => 90000,
            'stock' => 10,
        ]);

        session(['cart' => [
            $product->id => ['quantity' => 1],
        ]]);

        $this->actingAs($customer)
            ->get('/checkout')
            ->assertStatus(200)
            ->assertSee('Pilih metode pembayaran');

        $response = $this->actingAs($customer)->post('/checkout', [
            'shipping_address' => 'Jl. Mawar 12, Bandung',
            'payment_method' => 'bank_transfer',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['user_id' => $customer->id]);
        $this->assertDatabaseHas('payments', ['method' => 'bank_transfer']);
    }
}
