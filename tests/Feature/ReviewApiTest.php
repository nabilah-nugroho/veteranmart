<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_review_succeeds_after_order_is_completed(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();

        $order = Order::create([
            'code'        => 'ORD-20261204-REV01',
            'buyer_id'    => $buyer->id,
            'seller_id'   => $seller->id,
            'status'      => 'completed',
            'total_price' => 30000,
        ]);

        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $order->id,
                'rating'   => 5,
                'comment'  => 'Transaksi lancar.',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.rating', 5);

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_review_rejects_rating_outside_one_to_five_and_incomplete_order(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();

        $pendingOrder = Order::create([
            'code'        => 'ORD-20261204-REV02',
            'buyer_id'    => $buyer->id,
            'seller_id'   => $seller->id,
            'status'      => 'pending',
            'total_price' => 30000,
        ]);

        // Order belum completed -> ditolak
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $pendingOrder->id,
                'rating'   => 5,
                'comment'  => 'Belum selesai',
            ])
            ->assertStatus(422);

        $pendingOrder->update(['status' => 'completed']);

        // Rating < 1 atau > 5 -> ditolak
        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $pendingOrder->id,
                'rating'   => 0,
            ])
            ->assertStatus(422);

        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $pendingOrder->id,
                'rating'   => 6,
            ])
            ->assertStatus(422);
    }

    public function test_duplicate_review_is_rejected(): void
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();

        $order = Order::create([
            'code'        => 'ORD-20261204-REV03',
            'buyer_id'    => $buyer->id,
            'seller_id'   => $seller->id,
            'status'      => 'completed',
            'total_price' => 40000,
        ]);

        Review::create([
            'order_id'    => $order->id,
            'reviewer_id' => $buyer->id,
            'reviewee_id' => $seller->id,
            'rating'      => 4,
            'comment'     => 'Review pertama',
        ]);

        $this->actingAs($buyer)
            ->postJson('/api/reviews', [
                'order_id' => $order->id,
                'rating'   => 5,
                'comment'  => 'Review kedua',
            ])
            ->assertStatus(409);

        $this->assertDatabaseCount('reviews', 1);
    }
}