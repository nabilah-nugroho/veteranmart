<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_user_can_add_view_and_remove_favorite(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 5);

        $this->actingAs($user)
            ->postJson('/api/favorites', ['product_id' => $product->id])
            ->assertStatus(201);

        $this->actingAs($user)
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonFragment(['product_id' => $product->id]);

        $this->actingAs($user)
            ->deleteJson("/api/favorites/{$product->id}")
            ->assertOk();

        $this->actingAs($user)
            ->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonMissing(['product_id' => $product->id]);
    }

    public function test_user_can_add_and_view_a_product_in_cart(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 5);

        $this->actingAs($user)
            ->postJson('/api/cart/items', [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertOk()
            ->assertJsonPath('data.total_items', 2)
            ->assertJsonPath('data.items.0.quantity', 2)
            ->assertJsonPath('data.subtotal', 200000);
    }

    public function test_adding_same_product_increases_quantity_without_duplicate_item(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 5);

        $this->actingAs($user)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $this->actingAs($user)
            ->postJson('/api/cart/items', [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertJsonPath('data.total_items', 3);

        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_user_can_update_and_remove_cart_item(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 6);

        $this->actingAs($user)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertOk();

        $itemId = (int) $user->cart->items()->first()->id;

        $this->actingAs($user)
            ->patchJson("/api/cart/items/{$itemId}", ['quantity' => 4])
            ->assertOk()
            ->assertJsonPath('data.total_items', 4);

        $this->actingAs($user)
            ->deleteJson("/api/cart/items/{$itemId}")
            ->assertOk();

        $this->assertDatabaseMissing('cart_items', ['id' => $itemId]);
    }

    public function test_user_can_clear_cart(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 5);

        $this->actingAs($user)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertOk();

        $this->actingAs($user)
            ->deleteJson('/api/cart')
            ->assertNoContent();

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_rejects_quantity_above_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->product(stock: 1);

        $this->actingAs($user)
            ->postJson('/api/cart/items', [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('quantity');
    }

    public function test_user_cannot_modify_another_users_cart_item(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->product(stock: 3);

        $this->actingAs($owner)->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $itemId = (int) $owner->cart->items()->first()->id;

        $this->actingAs($otherUser)
            ->patchJson("/api/cart/items/{$itemId}", ['quantity' => 2])
            ->assertNotFound();
    }

    private function product(int $stock): Product
    {
        $category = Category::create(['name' => fake()->unique()->word()]);
        $seller = User::factory()->create();

        return Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Buku Laravel',
            'slug' => fake()->unique()->slug(),
            'price' => 100000,
            'stock' => $stock,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);
    }
}