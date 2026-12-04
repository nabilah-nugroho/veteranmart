<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_crud_own_product_and_validation_works(): void
    {
        $seller = User::factory()->create();
        $category = Category::factory()->create();

        // Test Validasi Form gagal
        $this->actingAs($seller, 'sanctum')
            ->postJson('/api/products', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'category_id', 'price', 'stock', 'condition', 'description']);

        // Test Tambah Produk
        $createRes = $this->actingAs($seller, 'sanctum')
            ->postJson('/api/products', [
                'title' => 'Sepatu Lari',
                'category_id' => $category->id,
                'price' => 350000,
                'stock' => 10,
                'condition' => 'new',
                'description' => 'Sepatu ringan untuk lari jarak jauh.',
            ])
            ->assertStatus(201);

        $productId = $createRes->json('data.id') ?? $createRes->json('id');

        // Test Edit Produk
        $this->actingAs($seller, 'sanctum')
            ->patchJson("/api/products/{$productId}", [
                'title' => 'Sepatu Lari Pro',
                'category_id' => $category->id,
                'price' => 400000,
                'stock' => 8,
                'condition' => 'new',
                'description' => 'Versi upgrade.',
            ])
            ->assertOk();

        // Test Hapus Produk
        $this->actingAs($seller, 'sanctum')
            ->deleteJson("/api/products/{$productId}")
            ->assertOk();
    }

   public function test_seller_cannot_access_or_modify_other_users_product(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create(); // <-- Tambahkan ini
        
        $product = Product::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id, // <-- Tambahkan ini
        ]);

        $this->actingAs($intruder, 'sanctum')
            ->patchJson("/api/products/{$product->id}", ['title' => 'Hacked'])
            ->assertStatus(403);

        $this->actingAs($intruder, 'sanctum')
            ->deleteJson("/api/products/{$product->id}")
            ->assertStatus(403);
    }

    public function test_image_upload_validation_primary_promotion_and_storage_cleanup(): void
    {
        Storage::fake('public');
        $seller = User::factory()->create();
        $category = Category::factory()->create(); // <-- Tambahkan ini
        
        $product = Product::factory()->create([
            'user_id' => $seller->id,
            'category_id' => $category->id, // <-- Tambahkan ini
        ]);

        // Test format & ukuran salah (>2MB dan PDF)
        $this->actingAs($seller, 'sanctum')
            ->postJson("/api/products/{$product->id}/images", [
                'images' => [
                    UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
                    UploadedFile::fake()->image('besar.jpg')->size(3000),
                ],
            ])
            ->assertStatus(422);

        // Test upload 2 gambar valid
        $img1 = UploadedFile::fake()->image('foto1.jpg')->size(500);
        $img2 = UploadedFile::fake()->image('foto2.webp')->size(500);

        $uploadRes = $this->actingAs($seller, 'sanctum')
            ->postJson("/api/products/{$product->id}/images", [
                'images' => [$img1, $img2],
            ])
            ->assertStatus(201);

        $firstId = $uploadRes->json('data.0.id');
        $secondId = $uploadRes->json('data.1.id');

        $firstModel = ProductImage::find($firstId);
        $secondModel = ProductImage::find($secondId);

        $this->assertTrue((bool) $firstModel->is_primary);
        $this->assertFalse((bool) $secondModel->is_primary);
        Storage::disk('public')->assertExists($firstModel->path);

        // Test set gambar utama ke gambar kedua
        $this->actingAs($seller, 'sanctum')
            ->patchJson("/api/product-images/{$secondId}/primary")
            ->assertOk();

        $this->assertTrue((bool) $secondModel->fresh()->is_primary);
        $this->assertFalse((bool) $firstModel->fresh()->is_primary);

        // Test hapus gambar utama -> gambar pertama otomatis promosi jadi utama & file hilang dari storage
        $this->actingAs($seller, 'sanctum')
            ->deleteJson("/api/product-images/{$secondId}")
            ->assertOk();

        Storage::disk('public')->assertMissing($secondModel->path);
        $this->assertTrue((bool) $firstModel->fresh()->is_primary);
    }
}