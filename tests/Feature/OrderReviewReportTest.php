<?php

namespace Tests\Feature;

use App\Models\MeetingPoint;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderReviewReportTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $email = 'mahasiswa1@upnvj.ac.id'): User
    {
        $userColumns = Schema::getColumnListing('users');
        $data = array_intersect_key([
            'name' => 'Mahasiswa Uji',
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
            'email_verified_at' => now(),
            'status' => 'active',
        ], array_flip($userColumns));

        $user = User::create($data);
        $user->forceFill([
            'email_verified_at' => now(),
            'status' => 'active',
        ])->save();

        return $user;
    }

    private function createAdmin(string $email = 'admin@upnvj.ac.id'): User
    {
        $userColumns = Schema::getColumnListing('users');
        $data = array_intersect_key([
            'name' => 'Admin Uji',
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'status' => 'active',
        ], array_flip($userColumns));

        $user = User::create($data);
        $user->forceFill([
            'email_verified_at' => now(),
            'status' => 'active',
        ])->save();

        return $user;
    }

    private function resolveCategoryId(): ?int
    {
        if (! Schema::hasTable('categories')) {
            return null;
        }

        $existing = DB::table('categories')->first();
        if ($existing) {
            return (int) $existing->id;
        }

        $columns = Schema::getColumnListing('categories');
        $payload = array_intersect_key([
            'name' => 'Umum',
            'slug' => 'umum',
            'created_at' => now(),
            'updated_at' => now(),
        ], array_flip($columns));

        return (int) DB::table('categories')->insertGetId($payload);
    }

    private function resolveMeetingPointId(): ?int
    {
        if (! Schema::hasTable('meeting_points')) {
            return null;
        }

        $existing = MeetingPoint::first();
        if ($existing) {
            return (int) $existing->id;
        }

        $columns = Schema::getColumnListing('meeting_points');
        $payload = array_intersect_key([
            'name' => 'Perpustakaan UPNVJ',
            'location' => 'Kampus Pondok Labu',
            'description' => 'Titik temu area kampus',
        ], array_flip($columns));

        return (int) MeetingPoint::create($payload)->id;
    }

    private function createProductForSeller(User $seller, array $overrides = []): Product
    {
        $title = $overrides['title'] ?? $overrides['name'] ?? 'Buku Catatan';
        $slug = $overrides['slug'] ?? (Str::slug($title) . '-' . Str::lower(Str::random(6)));

        $payload = array_merge([
            'category_id' => $this->resolveCategoryId(),
            'title' => $title,
            'name' => $title,
            'slug' => $slug,
            'description' => 'Produk uji coba',
            'price' => 25000,
            'stock' => 10,
            'seller_id' => $seller->id,
        ], $overrides);

        $columns = Schema::getColumnListing('products');
        $filtered = array_intersect_key($payload, array_flip($columns));

        return Product::create($filtered);
    }

    private function addToCart(User $buyer, Product $product, int $quantity): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $buyer->id]);
        $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $quantity],
        );
    }

    public function test_buyer_can_checkout_and_stock_is_reduced_accurately(): void
    {
        $seller = $this->createStudent('seller@upnvj.ac.id');
        $buyer = $this->createStudent('buyer@upnvj.ac.id');
        $product = $this->createProductForSeller($seller, ['price' => 15000, 'stock' => 5]);
        $meetingPointId = $this->resolveMeetingPointId();
        $this->addToCart($buyer, $product, 2);

        $response = $this->actingAs($buyer)->postJson('/api/orders/checkout', [
            'meeting_point_id' => $meetingPointId,
            'note' => 'Ketemuan jam istirahat',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', [
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'status' => 'pending',
            'total_price' => 30000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'price' => 15000,
            'quantity' => 2,
        ]);
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_buyer_cannot_buy_own_product_and_stock_cannot_go_negative(): void
    {
        $seller = $this->createStudent('owner@upnvj.ac.id');
        $buyer = $this->createStudent('other@upnvj.ac.id');

        $ownProduct = $this->createProductForSeller($seller, ['stock' => 5]);
        $limitedProduct = $this->createProductForSeller($seller, ['stock' => 2]);
        $this->addToCart($seller, $ownProduct, 1);

        $this->actingAs($seller)->postJson('/api/orders/checkout', [])->assertStatus(422);

        $this->addToCart($buyer, $limitedProduct, 5);
        $this->actingAs($buyer)->postJson('/api/orders/checkout', [])->assertStatus(422);

        $this->assertEquals(2, $limitedProduct->fresh()->stock);
    }

    public function test_checkout_splits_cart_items_by_seller(): void
    {
        $sellerOne = $this->createStudent('seller-one@upnvj.ac.id');
        $sellerTwo = $this->createStudent('seller-two@upnvj.ac.id');
        $buyer = $this->createStudent('multi-seller-buyer@upnvj.ac.id');
        $productOne = $this->createProductForSeller($sellerOne, ['title' => 'Produk Seller Satu']);
        $productTwo = $this->createProductForSeller($sellerTwo, ['title' => 'Produk Seller Dua']);

        $this->addToCart($buyer, $productOne, 1);
        $this->addToCart($buyer, $productTwo, 2);

        $response = $this->actingAs($buyer)->postJson('/api/orders/checkout', []);

        $response->assertCreated()->assertJsonCount(2, 'data');
        $this->assertDatabaseCount('orders', 2);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_order_access_is_restricted_to_buyer_and_seller(): void
    {
        $seller = $this->createStudent('s1@upnvj.ac.id');
        $buyer = $this->createStudent('b1@upnvj.ac.id');
        $outsider = $this->createStudent('out@upnvj.ac.id');
        $product = $this->createProductForSeller($seller, ['stock' => 4]);
        $this->addToCart($buyer, $product, 1);

        $orderId = $this->actingAs($buyer)->postJson('/api/orders/checkout', [])->assertStatus(201)->json('data.0.id');

        $this->actingAs($buyer)->getJson("/api/orders/{$orderId}")->assertStatus(200);
        $this->actingAs($seller)->getJson("/api/orders/{$orderId}")->assertStatus(200);
        $this->actingAs($outsider)->getJson("/api/orders/{$orderId}")->assertStatus(403);
    }

    public function test_review_requires_completed_order_valid_rating_and_no_duplicate(): void
    {
        $seller = $this->createStudent('rev_seller@upnvj.ac.id');
        $buyer = $this->createStudent('rev_buyer@upnvj.ac.id');
        $product = $this->createProductForSeller($seller, ['stock' => 4]);
        $this->addToCart($buyer, $product, 1);

        $orderId = $this->actingAs($buyer)->postJson('/api/orders/checkout', [])->assertStatus(201)->json('data.0.id');

        $this->actingAs($buyer)->postJson('/api/reviews', [
            'order_id' => $orderId,
            'rating' => 5,
            'comment' => 'Bagus',
        ])->assertStatus(422);

        Order::findOrFail($orderId)->update(['status' => 'completed']);

        $this->actingAs($buyer)->postJson('/api/reviews', [
            'order_id' => $orderId,
            'rating' => 6,
            'comment' => 'Rating berlebih',
        ])->assertStatus(422);

        $this->actingAs($buyer)->postJson('/api/reviews', [
            'order_id' => $orderId,
            'rating' => 5,
            'comment' => 'Sangat memuaskan',
        ])->assertStatus(201);

        $this->actingAs($buyer)->postJson('/api/reviews', [
            'order_id' => $orderId,
            'rating' => 4,
            'comment' => 'Review ulang',
        ])->assertStatus(422);

        $this->assertEquals(1, Review::where('order_id', $orderId)->count());
    }

    public function test_user_can_create_report_but_only_admin_can_list_view_and_update(): void
    {
        $reporter = $this->createStudent('reporter@upnvj.ac.id');
        $reportedUser = $this->createStudent('reported@upnvj.ac.id');
        $admin = $this->createAdmin('admin_test@upnvj.ac.id');

        $reportId = $this->actingAs($reporter)->postJson('/api/reports', [
            'reported_user_id' => $reportedUser->id,
            'reason' => 'Penipuan',
            'detail' => 'Tidak datang saat pertemuan',
        ])->assertStatus(201)->json('data.id');

        $this->actingAs($reporter)->getJson('/api/reports')->assertStatus(403);
        $this->actingAs($reporter)->getJson("/api/reports/{$reportId}")->assertStatus(403);
        $this->actingAs($reporter)->patchJson("/api/reports/{$reportId}/status", [
            'status' => 'reviewed',
        ])->assertStatus(403);

        $this->actingAs($admin)->getJson('/api/reports')->assertStatus(200);
        $this->actingAs($admin)->getJson("/api/reports/{$reportId}")->assertStatus(200);
        $this->actingAs($admin)->patchJson("/api/reports/{$reportId}/status", [
            'status' => 'resolved',
        ])->assertStatus(200);

        $this->assertDatabaseHas('reports', [
            'id' => $reportId,
            'status' => 'resolved',
            'handled_by' => $admin->id,
        ]);
    }
}
