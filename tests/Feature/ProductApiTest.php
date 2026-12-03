<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_authenticated_user_can_create_and_list_products(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);

        $this->actingAs($user)
            ->postJson('/api/products', [
                'title' => 'Laptop Bekas',
                'description' => 'Laptop untuk kebutuhan kuliah.',
                'price' => 2500000,
                'stock' => 2,
                'category_id' => $category->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'Laptop Bekas');

        $this->actingAs($user)
            ->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_user_can_view_product_detail(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Buku']);
        $product = Product::create([
            'seller_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Buku Laravel',
            'slug' => 'buku-laravel',
            'price' => 100000,
            'stock' => 1,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id);
    }

    public function test_user_cannot_update_another_users_product(): void
    {
        $seller = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::create(['name' => 'Fashion']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Jaket',
            'slug' => 'jaket',
            'price' => 150000,
            'stock' => 1,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);

        $this->actingAs($otherUser)
            ->putJson("/api/products/{$product->id}", [
                'title' => 'Jaket Diubah',
                'price' => 100000,
                'stock' => 1,
                'category_id' => $category->id,
            ])
            ->assertForbidden();
    }

    public function test_invalid_product_input_returns_validation_error(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/products', [
                'title' => '',
                'price' => 0,
                'stock' => -1,
                'category_id' => 999,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'price', 'stock', 'category_id']);
    }
}
