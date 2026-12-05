<?php

namespace Tests\Feature;

use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        $seller = $overrides['seller'] ?? User::factory()->create();

        if (isset($overrides['category'])) {
            $category = $overrides['category'];
        } else {
            $suffix = Str::random(6);
            $categoryName = ($overrides['category_name'] ?? 'Elektronik') . ' ' . $suffix;
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);
        }

        unset($overrides['seller'], $overrides['category'], $overrides['category_name']);

        $title = $overrides['title'] ?? 'Produk Uji ' . Str::random(6);

        return Product::create(array_merge([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(4),
            'description' => 'Deskripsi produk untuk pengujian katalog.',
            'price' => 150000,
            'stock' => 5,
            'condition' => 'baru',
            'status' => 'aktif',
        ], $overrides));
    }

    public function test_catalog_without_filter_returns_active_products(): void
    {
        $activeA = $this->createProduct(['title' => 'Laptop Kampus', 'status' => 'aktif']);
        $activeB = $this->createProduct(['title' => 'Buku Algoritma', 'status' => 'aktif']);
        $draftProduct = $this->createProduct(['title' => 'Produk Draft', 'status' => 'draft']);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonCount(2, 'data');

        $ids = collect($response->json('data'))->pluck('id');
        $this->assertTrue($ids->contains($activeA->id));
        $this->assertTrue($ids->contains($activeB->id));
        $this->assertFalse($ids->contains($draftProduct->id));
    }

    public function test_catalog_search_filters_by_keyword(): void
    {
        $target = $this->createProduct([
            'title' => 'Kalkulator Scientific',
            'description' => 'Cocok untuk teknik dan matematika',
        ]);
        $other = $this->createProduct([
            'title' => 'Jaket Almamater',
            'description' => 'Ukuran L',
        ]);

        $response = $this->getJson('/api/products?search=Kalkulator');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id);

        $ids = collect($response->json('data'))->pluck('id');
        $this->assertFalse($ids->contains($other->id));
    }

    public function test_catalog_filters_by_category(): void
    {
        $electronicsName = 'Elektronik ' . Str::random(4);
        $booksName = 'Buku ' . Str::random(4);

        $electronics = Category::create([
            'name' => $electronicsName,
            'slug' => Str::slug($electronicsName),
        ]);
        $books = Category::create([
            'name' => $booksName,
            'slug' => Str::slug($booksName),
        ]);

        $inElectronics = $this->createProduct([
            'title' => 'Mouse Wireless',
            'category' => $electronics,
        ]);
        $this->createProduct([
            'title' => 'Novel Fiksi',
            'category' => $books,
        ]);

        $response = $this->getJson("/api/products?category_id={$electronics->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $inElectronics->id);
    }

    public function test_catalog_filters_by_condition(): void
    {
        $newItem = $this->createProduct([
            'title' => 'Notebook Baru',
            'condition' => 'baru',
        ]);
        $this->createProduct([
            'title' => 'Kemeja Bekas',
            'condition' => 'bekas',
        ]);

        $response = $this->getJson('/api/products?condition=baru');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $newItem->id);
    }

    public function test_product_detail_returns_product_data_and_renders_page(): void
    {
        $product = $this->createProduct([
            'title' => 'Modul Praktikum Basis Data',
            'price' => 45000,
        ]);

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.title', 'Modul Praktikum Basis Data');

        $this->get("/produk/{$product->id}")
            ->assertOk()
            ->assertViewIs('products.show');
    }

    public function test_product_not_found_returns_404_and_empty_search_returns_empty_data(): void
    {
        $this->getJson('/api/products/999999')
            ->assertNotFound();

        $this->getJson('/api/products?search=KataKunciYangTidakAdaSamaSekali')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_catalog_pagination_returns_expected_page_and_meta(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->createProduct([
                'title' => "Produk Ke-{$i}",
                'created_at' => now()->subMinutes(10 - $i),
                'updated_at' => now()->subMinutes(10 - $i),
            ]);
        }

        $page1 = $this->getJson('/api/products?per_page=2&page=1');
        $page1->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.last_page', 3);

        $page2 = $this->getJson('/api/products?per_page=2&page=2');
        $page2->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_catalog_api_error_returns_server_error_status(): void
    {
        $mockController = \Mockery::mock(ProductController::class);
        $mockController->shouldReceive('index')
            ->once()
            ->andThrow(new \RuntimeException('Simulated product API failure'));

        $this->app->instance(ProductController::class, $mockController);

        $this->getJson('/api/products')
            ->assertStatus(500);
    }
}