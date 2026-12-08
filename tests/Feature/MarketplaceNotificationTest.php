<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketplaceNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function productFor(User $seller): Product
    {
        $slug = fake()->unique()->slug();
        return Product::create([
            'seller_id' => $seller->id,
            'category_id' => Category::firstOrCreate(['name' => 'Buku'], ['slug' => 'buku'])->id,
            'title' => $slug, 'slug' => $slug, 'price' => 1000, 'stock' => 1,
            'condition' => 'bekas', 'status' => 'aktif',
        ]);
    }

    public function test_checkout_confirmation_and_review_notify_only_the_intended_participant(): void
    {
        $buyer = User::factory()->create();
        $sellers = User::factory()->count(2)->create();
        $cart = Cart::create(['user_id' => $buyer->id]);
        foreach ($sellers as $seller) {
            $cart->items()->create(['product_id' => $this->productFor($seller)->id, 'quantity' => 1]);
        }
        $orders = $this->actingAs($buyer)->postJson('/api/orders/checkout')->assertCreated()->json('data');
        $this->assertCount(2, $orders);
        $this->getJson('/api/notifications')->assertJsonPath('unread_count', 0);
        foreach ($orders as $order) {
            $seller = $sellers->find($order['seller_id']);
            $this->actingAs($seller)->getJson('/api/notifications')->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.type', 'order_created')->assertJsonPath('data.0.url', '/orders/'.$order['id']);
        }

        $id = $orders[0]['id'];
        $seller = $sellers->find($orders[0]['seller_id']);
        $review = ['order_id' => $id, 'rating' => 5];
        $this->actingAs($buyer)->postJson('/api/reviews', $review)->assertUnprocessable();
        $this->assertDatabaseCount('notifications', 2);
        $this->actingAs($seller);
        for ($i = 0; $i < 2; $i++) {
            $this->patchJson("/api/orders/$id/status", ['status' => 'confirmed'])->assertOk();
        }
        $this->actingAs($buyer)->getJson('/api/notifications')->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.type', 'order_confirmed')->assertJsonPath('data.0.url', "/orders/$id");
        $this->patchJson("/api/orders/$id/status", ['status' => 'completed'])->assertOk();
        $this->postJson('/api/reviews', $review)->assertCreated();
        $this->postJson('/api/reviews', $review)->assertConflict();
        $this->actingAs($seller)->getJson('/api/notifications')->assertJsonCount(2, 'data')
            ->assertJsonFragment(['type' => 'review_received', 'url' => "/orders/$id#order-review-section"]);
        $this->assertDatabaseCount('notifications', 4);
    }

    public function test_failed_checkout_and_outer_rollback_leave_no_notifications(): void
    {
        $buyer = User::factory()->create();
        $product = $this->productFor(User::factory()->create());
        $cart = Cart::create(['user_id' => $buyer->id]);
        $item = $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);
        $this->actingAs($buyer)->postJson('/api/orders/checkout')->assertUnprocessable();
        $this->assertDatabaseCount('notifications', 0);

        $item->update(['quantity' => 1]);
        DB::beginTransaction();
        try {
            $this->postJson('/api/orders/checkout')->assertCreated();
            $this->assertDatabaseCount('notifications', 0);
        } finally {
            DB::rollBack();
        }
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_chat_notifies_the_other_participant_and_reads_only_received_messages(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $id = $this->actingAs($buyer)->postJson('/api/conversations', ['product_id' => $this->productFor($seller)->id])
            ->assertCreated()->json('data.id');
        $messages = "/api/conversations/$id/messages";
        $this->postJson($messages, ['body' => '  '])->assertUnprocessable();
        $this->assertDatabaseCount('notifications', 0);
        $first = $this->postJson($messages, ['body' => 'Halo'])->assertCreated()->json('data.id');
        $this->postJson($messages, ['body' => 'Masih ada?'])->assertCreated();
        $this->patchJson("/api/messages/$first/read")->assertOk();
        $this->actingAs($seller)->getJson('/api/notifications')->assertJsonPath('unread_count', 2)
            ->assertJsonPath('data.0.type', 'message_received')->assertJsonPath('data.0.url', "/chat?conversation=$id");
        $this->patchJson("/api/messages/$first/read")->assertOk();
        $this->getJson('/api/notifications')->assertJsonPath('unread_count', 1);
        $this->postJson($messages, ['body' => 'Ada'])->assertCreated();
        $this->getJson($messages)->assertOk();
        $this->getJson('/api/notifications')->assertJsonPath('unread_count', 0);
        $this->actingAs($buyer)->getJson('/api/notifications')->assertJsonPath('unread_count', 1)
            ->assertJsonPath('data.0.url', "/chat?conversation=$id");
    }

    public function test_verified_user_dashboard_renders_the_notification_bell(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create())->get('/dashboard')->assertOk()
            ->assertSee('data-notifications-endpoint="/api/notifications"', false)
            ->assertSee('data-read-endpoint-template="/api/notifications/__ID__/read"', false);
    }

    public function test_feed_limits_results_but_counts_all_unread_notifications_for_the_current_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->getJson('/api/notifications')->assertExactJson(['data' => [], 'unread_count' => 0]);

        $this->freezeTime();
        for ($i = 1; $i <= 21; $i++) {
            $this->travel(1)->seconds();
            $user->notify(new MarketplaceNotification('order_created', "Pesanan $i", "/orders/$i"));
        }
        $other->notify(new MarketplaceNotification('order_created', 'Pesanan privat', '/orders/42'));

        $this->getJson('/api/notifications')->assertOk()
            ->assertJsonCount(20, 'data')->assertJsonPath('unread_count', 21)
            ->assertJsonPath('data.0.type', 'order_created')->assertJsonPath('data.0.message', 'Pesanan 21')
            ->assertJsonPath('data.0.url', '/orders/21')->assertJsonPath('data.0.read_at', null)
            ->assertJsonPath('data.19.message', 'Pesanan 2')
            ->assertJsonMissing(['message' => 'Pesanan privat']);
    }

    public function test_marking_read_is_private_and_preserves_first_read_time(): void
    {
        $owner = User::factory()->create();
        $owner->notify(new MarketplaceNotification('order_confirmed', 'Pesanan dikonfirmasi', '/orders/1'));
        $notification = $owner->notifications()->firstOrFail();
        $url = "/api/notifications/{$notification->id}/read";

        $this->actingAs(User::factory()->create())->patchJson($url)->assertNotFound();
        $this->assertNull($notification->fresh()->read_at);
        $this->actingAs($owner)->patchJson('/api/notifications/'.Str::uuid().'/read')->assertNotFound();
        $firstRead = $this->patchJson($url)->assertOk()->assertJsonPath('unread_count', 0)
            ->assertJsonPath('data.id', $notification->id)->json('data.read_at');
        $this->assertNotNull($firstRead);
        $this->travel(5)->minutes();
        $this->patchJson($url)->assertOk()->assertJsonPath('data.read_at', $firstRead)->assertJsonPath('unread_count', 0);
    }

    public function test_marketplace_endpoints_require_a_verified_non_admin_user(): void
    {
        $read = '/api/notifications/'.Str::uuid().'/read';
        $this->getJson('/api/notifications')->assertUnauthorized();
        $this->patchJson($read)->assertUnauthorized();
        foreach ([User::factory()->unverified()->create(), User::factory()->create(['role' => 'admin'])] as $user) {
            $this->actingAs($user)->getJson('/api/notifications')->assertForbidden();
            $this->patchJson($read)->assertForbidden();
        }
    }
}
