<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\MeetingPoint;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_checkout_succeeds_calculates_total_reduces_stock_and_clears_cart(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $product = $this->createActiveProduct($seller->id, price: 25000, stock: 8);

        $meetingPoint = MeetingPoint::create([
            'name' => 'Kantin Fakultas Teknik',
            'description' => 'Area depan',
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $buyer->id]);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response = $this->actingAs($buyer)
            ->postJson('/api/orders/checkout', [
                'meeting_point_id' => $meetingPoint->id,
                'note' => 'Ketemu jam 13.00',
            ])
            ->assertStatus(201);

        $orders = $response->json('data');
        $this->assertNotEmpty($orders);
        $this->assertEquals(75000, (int) $orders[0]['total_price']);

        $orderId = (int) $orders[0]['id'];

        $this->assertEquals(5, (int) $product->fresh()->stock);
        $this->assertGreaterThanOrEqual(0, (int) $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        $this->actingAs($buyer)
            ->getJson("/api/orders/{$orderId}")
            ->assertStatus(200);

        $this->actingAs($seller)
            ->getJson("/api/orders/{$orderId}")
            ->assertStatus(200);

        $stranger = User::factory()->create();
        $this->actingAs($stranger)
            ->getJson("/api/orders/{$orderId}")
            ->assertStatus(403);
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $product = $this->createActiveProduct($seller->id, price: 15000, stock: 2);

        $cart = Cart::create(['user_id' => $buyer->id]);
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $this->actingAs($buyer)
            ->postJson('/api/orders/checkout', [])
            ->assertStatus(422);

        $this->assertEquals(2, (int) $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_status_can_be_updated_according_to_role(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();

        $order = Order::create([
            'code' => 'ORD-20261204-TEST01',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'status' => 'pending',
            'total_price' => 50000,
        ]);

        $this->actingAs($seller)
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'confirmed'])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed');

        $this->actingAs($buyer)
            ->patchJson("/api/orders/{$order->id}/status", ['status' => 'completed'])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');
    }

    private function createActiveProduct(int $sellerId, int $price, int $stock): Product
    {
        $category = Category::create(['name' => fake()->unique()->word()]);

        return Product::create([
            'seller_id' => $sellerId,
            'category_id' => $category->id,
            'title' => 'Produk Uji ' . fake()->unique()->word(),
            'slug' => fake()->unique()->slug(),
            'price' => $price,
            'stock' => $stock,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);
    }
}