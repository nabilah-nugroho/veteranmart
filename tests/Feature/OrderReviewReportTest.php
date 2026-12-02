<?php

namespace Tests\Feature;

use App\Models\MeetingPoint;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderReviewReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_checkout_and_stock_decreases(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $mp = MeetingPoint::factory()->create();
        $product = Product::factory()->create([
            'user_id' => $seller->id,
            'price' => 50000,
            'stock' => 10,
        ]);

        $response = $this->actingAs($buyer)->postJson('/api/orders', [
            'meeting_point_id' => $mp->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.total_price', '150000.00');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 7,
        ]);
    }

    public function test_buyer_cannot_buy_own_product_or_exceed_stock(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $mp = MeetingPoint::factory()->create();
        $product = Product::factory()->create([
            'user_id' => $seller->id,
            'stock' => 2,
        ]);

        // Beli produk sendiri -> gagal
        $this->actingAs($seller)->postJson('/api/orders', [
            'meeting_point_id' => $mp->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertUnprocessable();

        // Beli melebihi stok -> gagal & stok tetap 2
        $this->actingAs($buyer)->postJson('/api/orders', [
            'meeting_point_id' => $mp->id,
            'items' => [['product_id' => $product->id, 'quantity' => 5]],
        ])->assertUnprocessable();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 2]);
    }

    public function test_review_rules_completed_status_rating_range_and_no_duplicates(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $mp = MeetingPoint::factory()->create();

        $order = Order::create([
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'meeting_point_id' => $mp->id,
            'status' => 'pending',
            'total_price' => 10000,
        ]);

        // Gagal jika status belum completed
        $this->actingAs($buyer)->postJson("/api/orders/{$order->id}/reviews", [
            'rating' => 5,
        ])->assertUnprocessable();

        $order->update(['status' => 'completed']);

        // Gagal jika rating di luar 1-5
        $this->actingAs($buyer)->postJson("/api/orders/{$order->id}/reviews", [
            'rating' => 6,
        ])->assertUnprocessable();

        // Berhasil jika completed & rating valid
        $this->actingAs($buyer)->postJson("/api/orders/{$order->id}/reviews", [
            'rating' => 5,
            'comment' => 'Barang sesuai!',
        ])->assertCreated();

        // Gagal jika review dua kali
        $this->actingAs($buyer)->postJson("/api/orders/{$order->id}/reviews", [
            'rating' => 4,
        ])->assertUnprocessable();
    }

    public function test_report_creation_and_admin_access_control(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $reported = User::factory()->create();

        // User membuat laporan
        $res = $this->actingAs($user)->postJson('/api/reports', [
            'reported_user_id' => $reported->id,
            'reason' => 'Penipuan',
        ])->assertCreated();

        $reportId = $res->json('data.id');

        // User biasa dilarang melihat daftar laporan
        $this->actingAs($user)->getJson('/api/admin/reports')->assertForbidden();

        // Admin bisa melihat & menangani laporan
        $this->actingAs($admin)->getJson('/api/admin/reports')->assertOk();
        $this->actingAs($admin)->patchJson("/api/admin/reports/{$reportId}/status", [
            'status' => 'resolved',
        ])->assertOk()->assertJsonPath('data.handled_by', $admin->id);
    }
}