<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_seeder_seeds_local_indonesian_products(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertDatabaseHas('products', ['sku' => 'CT-PROD-001', 'name' => 'Biji Kopi Gayo Arabika Grade 1']);
        $this->assertDatabaseHas('products', ['sku' => 'CT-PROD-003', 'name' => 'Baju Batik Tulis Sutra Solo']);
    }

    public function test_customer_can_browse_add_to_cart_and_checkout_with_stock_decrement(): void
    {
        $this->seed(ProductSeeder::class);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::where('sku', 'CT-PROD-001')->firstOrFail();
        $initialStock = $product->stock;

        $this->actingAs($customer)
            ->get('/products')
            ->assertStatus(200)
            ->assertSee($product->name);

        $this->actingAs($customer)
            ->post("/cart/add/{$product->id}", ['quantity' => 3])
            ->assertRedirect('/cart');

        $this->actingAs($customer)
            ->post('/checkout', [
                'recipient_name' => 'Budi Santoso',
                'recipient_phone' => '+628123456789',
                'destination_country' => 'Netherlands',
                'shipping_address' => 'Maasvlakte 12, Rotterdam',
                'payment_method' => 'BANK_TRANSFER',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->first();
        $this->assertNotNull($order);
        $this->assertSame('PENDING_PAYMENT', $order->status);
        $this->assertSame($initialStock - 3, $product->fresh()->stock);
    }

    public function test_customer_cannot_view_other_customers_order_or_operator_panels(): void
    {
        $this->seed(ProductSeeder::class);
        $customerA = User::factory()->create(['role' => 'customer']);
        $customerB = User::factory()->create(['role' => 'customer']);

        $orderB = Order::create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $customerB->id,
            'recipient_name' => 'Test',
            'recipient_phone' => '0811',
            'destination_country' => 'Japan',
            'shipping_address' => 'Tokyo',
            'subtotal_amount' => 100000,
            'shipping_fee' => 150000,
            'total_amount' => 250000,
            'status' => 'PENDING_PAYMENT',
        ]);

        $this->actingAs($customerA)->get("/orders/{$orderB->id}")->assertStatus(403);
        $this->actingAs($customerA)->get('/operator/products')->assertStatus(403);
        $this->actingAs($customerA)->get('/operator/orders')->assertStatus(403);
    }

    public function test_operator_can_add_product_and_verify_payment(): void
    {
        $this->seed(ProductSeeder::class);
        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::firstOrFail();

        // Operator adds new product
        $this->actingAs($operator)
            ->post('/operator/products', [
                'category_id' => $product->category_id,
                'name' => 'Kopi Luwak Aceh Spesial',
                'sku' => 'CT-PROD-999',
                'description' => 'Kopi luwak asli dataran tinggi Gayo.',
                'price' => 450000,
                'stock' => 20,
                'unit' => 'kg',
            ])
            ->assertRedirect('/operator/products');

        $this->assertDatabaseHas('products', ['sku' => 'CT-PROD-999']);

        // Customer places order and operator verifies payment
        $this->actingAs($customer)->post("/cart/add/{$product->id}", ['quantity' => 1]);
        $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Sari',
            'recipient_phone' => '0812',
            'destination_country' => 'Singapore',
            'shipping_address' => 'Orchard Rd',
            'payment_method' => 'BANK_TRANSFER',
        ]);

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($operator)
            ->post("/operator/orders/{$order->id}/verify-payment", ['action' => 'VERIFY'])
            ->assertRedirect();

        $this->assertSame('PAID', $order->fresh()->status);
        $this->assertSame('VERIFIED', $order->payment->fresh()->status);
    }
}
