<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketplaceNotificationTest extends TestCase
{
    use RefreshDatabase;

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
