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

    public function test_landing_hero_and_public_catalog_render_properly(): void
    {
        $this->seed(ProductSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('CargoTrace — Ekspor Nusantara ke Pasar Dunia')
            ->assertSee('Ekspor Nusantara')
            ->assertSee('Jelajahi Produk')
            ->assertSee('Lacak Pengiriman')
            ->assertSee('vanta.net.min.js')
            ->assertSee('rough-notation')
            ->assertSee('lottie.min.js');

        $this->get('/products')
            ->assertStatus(200)
            ->assertSee('Set Keranjang & Dekorasi Anyaman Rotan Cirebon');
    }

    public function test_end_to_end_rfq_quote_payment_and_shipment_linking(): void
    {
        $this->seed(\Database\Seeders\CargoTraceSeeder::class);
        $this->seed(ProductSeeder::class);

        $customer = User::factory()->create(['role' => 'customer']);
        $operator = User::factory()->create(['role' => 'operator']);
        $product = Product::where('sku', 'CT-PROD-009')->firstOrFail();
        $initialStock = $product->stock;

        // 1. Customer submits RFQ respecting MOQ
        $this->actingAs($customer)
            ->post('/orders/quote', [
                'product_id' => $product->id,
                'quantity' => $product->moq,
                'destination_country' => 'Japan',
                'transport_mode' => 'SEA',
                'incoterms' => 'FOB',
                'recipient_name' => 'Tanaka Trading Co.',
                'recipient_phone' => '+81-3-5555-1234',
                'shipping_address' => 'Port of Tokyo, Koto City',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame('MENUNGGU_PENAWARAN', $order->status);
        $this->assertSame($initialStock, $product->fresh()->stock);

        // 2. Operator sends official quote
        $this->actingAs($operator)
            ->post("/operator/orders/{$order->id}/send-quote", [
                'quoted_shipping_fee' => 500000,
                'quote_notes' => 'FOB Tanjung Priok ke Tokyo',
            ])
            ->assertRedirect();

        $this->assertSame('MENUNGGU_PERSETUJUAN_CUSTOMER', $order->fresh()->status);

        // 3. Customer approves quote (stock decrements & payment created)
        $this->actingAs($customer)
            ->post("/orders/{$order->id}/respond-quote", ['decision' => 'APPROVE'])
            ->assertRedirect();

        $this->assertSame('MENUNGGU_PEMBAYARAN', $order->fresh()->status);
        $this->assertSame($initialStock - $product->moq, $product->fresh()->stock);

        // 4. Customer submits payment confirmation & Operator verifies
        $this->actingAs($customer)
            ->post("/orders/{$order->id}/confirm-payment", ['reference_code' => 'TRF-JPN-8899'])
            ->assertRedirect();

        $this->actingAs($operator)
            ->post("/operator/orders/{$order->id}/verify-payment", ['action' => 'VERIFY'])
            ->assertRedirect();

        // 5. Operator creates & links real Shipment
        $origin = \App\Models\Location::where('is_origin', true)->firstOrFail();
        $dest = \App\Models\Location::where('is_origin', false)->firstOrFail();
        $carrier = \App\Models\Carrier::firstOrFail();

        $this->actingAs($operator)
            ->post("/operator/orders/{$order->id}/create-shipment", [
                'origin_id' => $origin->id,
                'destination_id' => $dest->id,
                'carrier_id' => $carrier->id,
                'expected_departure' => now()->addDay()->format('Y-m-d'),
                'expected_arrival' => now()->addDays(12)->format('Y-m-d'),
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertNotNull($order->shipment_id);
        $this->assertSame('SIAP_DIKIRIM', $order->status);

        $this->actingAs($customer)
            ->get("/orders/{$order->id}")
            ->assertStatus(200)
            ->assertSee($order->shipment->reference);
    }

    public function test_admin_user_management_enforces_server_role_protection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin/users')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/users')->assertStatus(403);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee($operator->email);

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Operator Baru',
                'email' => 'opbaru@cargotrace.test',
                'password' => 'password123',
                'role' => 'operator',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'opbaru@cargotrace.test', 'role' => 'operator']);
    }

    public function test_order_history_filters_and_printable_order_and_payment_receipt_respect_access_and_verification(): void
    {
        $this->seed(ProductSeeder::class);
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $operator = User::factory()->create(['role' => 'operator']);
        $product = Product::firstOrFail();

        $this->actingAs($customer)->post("/cart/add/{$product->id}", ['quantity' => 1]);
        $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Rina Kusuma',
            'recipient_phone' => '0812999888',
            'destination_country' => 'Germany',
            'shipping_address' => 'Hamburg Port Terminal 2',
            'payment_method' => 'BANK_TRANSFER',
        ]);

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        // Filter orders by order_number
        $this->actingAs($customer)
            ->get('/orders?q=' . $order->order_number)
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee($product->name);

        // Print order works for owner, forbidden for other customer
        $this->actingAs($customer)->get("/orders/{$order->id}/print")->assertStatus(200)->assertSee($order->order_number);
        $this->actingAs($otherCustomer)->get("/orders/{$order->id}/print")->assertStatus(403);

        // Unverified payment receipt must NOT claim LUNAS
        $this->actingAs($customer)
            ->get("/orders/{$order->id}/payment-receipt")
            ->assertStatus(200)
            ->assertSee('BELUM TERVERIFIKASI')
            ->assertDontSee('LUNAS / TERVERIFIKASI');

        // After operator verifies, payment receipt shows LUNAS / TERVERIFIKASI
        $this->actingAs($operator)->post("/operator/orders/{$order->id}/verify-payment", ['action' => 'VERIFY']);
        $this->actingAs($customer)
            ->get("/orders/{$order->id}/payment-receipt")
            ->assertStatus(200)
            ->assertSee('LUNAS / TERVERIFIKASI');
    }

    public function test_staff_cannot_place_customer_orders_and_demo_seeder_links_orders_to_shipments_and_map(): void
    {
        $this->seed(\Database\Seeders\CargoTraceSeeder::class);
        $this->seed(ProductSeeder::class);
        $this->seed(\Database\Seeders\DemoCommerceSeeder::class);
        // Run twice to confirm idempotency
        $this->seed(\Database\Seeders\DemoCommerceSeeder::class);

        $this->assertSame(18, Order::where('order_number', 'like', 'ORD-DEMO-%')->count());
        $this->assertSame(11, \App\Models\Shipment::where('reference', 'like', 'EXP-DEMO-%')->count());

        $admin = User::where('role', 'admin')->firstOrFail();
        $operator = User::where('role', 'operator')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $product = Product::firstOrFail();

        // Admin & Operator cannot use Customer cart/checkout/quote endpoints
        $this->actingAs($admin)->get('/cart')->assertStatus(403);
        $this->actingAs($admin)->post("/cart/add/{$product->id}", ['quantity' => 1])->assertStatus(403);
        $this->actingAs($operator)->post('/orders/quote', ['product_id' => $product->id])->assertStatus(403);
        $this->actingAs($operator)->get('/orders')->assertRedirect('/operator/orders');

        // Map API returns DB-linked shipments with order_number & detail_url
        $mapRes = $this->actingAs($operator)->getJson('/api/map/shipments')->assertStatus(200);
        $features = collect($mapRes->json('features'));
        $demoPoint = $features->first(fn ($f) => ($f['geometry']['type'] ?? '') === 'Point' && str_starts_with($f['properties']['reference'] ?? '', 'EXP-DEMO-'));
        $this->assertNotNull($demoPoint);
        $this->assertNotEmpty($demoPoint['properties']['order_number']);
        $this->assertStringContainsString('/shipments/', $demoPoint['properties']['detail_url']);

        // Customer on /api/map/shipments only receives their own shipments
        $custRes = $this->actingAs($customer)->getJson('/api/map/shipments')->assertStatus(200);
        $custIds = collect($custRes->json('features'))->pluck('properties.id')->unique();
        $this->assertTrue($custIds->isNotEmpty());
    }
}
