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

class TransactionFlowAndMobileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_end_to_end_favorite_cart_checkout_order_and_review_flow(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $stranger = User::factory()->create();
        $product = $this->createActiveProduct($seller->id, price: 50000, stock: 5);

        $meetingPoint = MeetingPoint::create([
            'name' => 'Perpustakaan Pusat',
            'description' => 'Lobi utama',
            'is_active' => true,
        ]);

        // 1. Tambah, lihat, dan hapus favorit
        $this->actingAs($buyer)
            ->postJson('/api/favorites', ['product_id' => $product->id])
            ->assertCreated();

        $this->actingAs($buyer)
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonFragment(['product_id' => $product->id]);

        $this->actingAs($buyer)
            ->deleteJson("/api/favorites/{$product->id}")
            ->assertOk();

        // 2. Tambah, ubah, dan hapus item cart
        $this->actingAs($buyer)
            ->postJson('/api/cart/items', [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('data.subtotal', 50000);

        $cart = Cart::query()->where('user_id', $buyer->id)->firstOrFail();
        $firstItemId = (int) $cart->items()->firstOrFail()->id;

        $this->actingAs($buyer)
            ->patchJson("/api/cart/items/{$firstItemId}", ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('data.subtotal', 100000);

        $this->actingAs($buyer)
            ->deleteJson("/api/cart/items/{$firstItemId}")
            ->assertOk();

        $this->assertDatabaseCount('cart_items', 0);

        // Isi ulang cart lalu checkout
        $this->actingAs($buyer)
            ->postJson('/api/cart/items', [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertOk();

        $checkoutResponse = $this->actingAs($buyer)
            ->postJson('/api/orders/checkout', [
                'meeting_point_id' => $meetingPoint->id,
                'note' => 'Ketemu jam 14.00',
            ])
            ->assertStatus(201);

        $orderId = (int) $checkoutResponse->json('data.0.id');

        // Stok berkurang (5 - 2 = 3), tidak negatif, dan cart kosong
        $this->assertSame(3, (int) $product->fresh()->stock);
        $this->assertGreaterThanOrEqual(0, (int) $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        // Detail order: buyer & seller boleh akses, user lain ditolak
        $this->actingAs($buyer)->getJson("/api/orders/{$orderId}")->assertOk();
        $this->actingAs($seller)->getJson("/api/orders/{$orderId}")->assertOk();
        $this->actingAs($stranger)->getJson("/api/orders/{$orderId}")->assertForbidden();

        // Review sebelum order selesai ditolak
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $orderId,
                'rating' => 5,
                'comment' => 'Belum selesai',
            ])
            ->assertStatus(422);

        // Seller konfirmasi lalu buyer selesaikan order
        $this->actingAs($seller)
            ->patchJson("/api/orders/{$orderId}/status", ['status' => 'confirmed'])
            ->assertOk();

        $this->actingAs($buyer)
            ->patchJson("/api/orders/{$orderId}/status", ['status' => 'completed'])
            ->assertOk();

        // Rating di luar 1..5 ditolak
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $orderId,
                'rating' => 6,
                'comment' => 'Rating berlebih',
            ])
            ->assertStatus(422);

        // Review valid berhasil
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $orderId,
                'rating' => 5,
                'comment' => 'Transaksi lancar.',
            ])
            ->assertCreated();

        // Review duplikat ditolak (409)
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $orderId,
                'rating' => 4,
                'comment' => 'Duplikat',
            ])
            ->assertStatus(409);
    }

    public function test_mobile_responsive_rules_and_transaction_pages_render(): void
    {
        $user = User::factory()->create();
        $seller = User::factory()->create();
        $order = Order::create([
            'code' => 'ORD-20261204-MOB001',
            'buyer_id' => $user->id,
            'seller_id' => $seller->id,
            'status' => 'completed',
            'total_price' => 50000,
        ]);

        $cssPath = resource_path('css/features/transactions.css');
        $this->assertFileExists($cssPath);

        $css = (string) file_get_contents($cssPath);
        $this->assertStringContainsString('@media (max-width: 767px)', $css);
        $this->assertStringContainsString('overflow-x: clip', $css);
        $this->assertStringContainsString('.tx-favorites-grid', $css);
        $this->assertStringContainsString('.tx-cart-layout', $css);
        $this->assertStringContainsString('.tx-checkout-grid', $css);
        $this->assertStringContainsString('.tx-orders-table-wrap', $css);
        $this->assertStringContainsString('.tx-orders-cards', $css);
        $this->assertStringContainsString('.tx-review-form', $css);
        $this->assertStringContainsString('.tx-modal-dialog', $css);

        foreach (['/favorites', '/cart', '/checkout', '/orders', "/orders/{$order->id}"] as $uri) {
            $response = $this->actingAs($user)->get($uri);
            if ($response->status() === 500) {
                $this->fail("URI [{$uri}] mengembalikan 500: " . ($response->exception?->getMessage() ?? 'tanpa pesan'));
            }
            $this->assertNotContains($response->status(), [404, 500]);
        }
    }

    private function createActiveProduct(int $sellerId, int $price, int $stock): Product
    {
        $category = Category::create(['name' => fake()->unique()->word()]);

        return Product::create([
            'seller_id' => $sellerId,
            'category_id' => $category->id,
            'title' => 'Produk Transaksi ' . fake()->unique()->word(),
            'slug' => fake()->unique()->slug(),
            'price' => $price,
            'stock' => $stock,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);
    }
}