<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_crud_own_product_and_validation_works()
    {
        Storage::fake('public');
        $seller = User::factory()->create(['role' => 'seller']);
        
        $category = Category::firstOrCreate(['id' => 1], ['name' => 'Elektronik']);

        // 1. Test Tambah Produk (Menggunakan prefix route seller.products.)
        $response = $this->actingAs($seller)->postJson(route('seller.products.store'), [
            'title' => 'Produk Test',
            'slug' => 'produk-test',
            'price' => 10000,
            'stock' => 5,
            'description' => 'Deskripsi produk test',
            'category_id' => $category->id,
        ]);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('products', ['title' => 'Produk Test', 'seller_id' => $seller->id]);

        $product = Product::where('title', 'Produk Test')->first();

        // 2. Test Edit Produk
        $response = $this->actingAs($seller)->putJson(route('seller.products.update', $product->id), [
            'title' => 'Produk Test Updated',
            'slug' => 'produk-test-updated',
            'price' => 15000,
            'stock' => 10,
            'description' => 'Deskripsi update',
            'category_id' => $category->id,
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('products', ['title' => 'Produk Test Updated']);

        // 3. Test Hapus Produk (Mengharapkan status 204 No Content)
        $response = $this->actingAs($seller)->deleteJson(route('seller.products.destroy', $product->id));
        $response->assertStatus(204);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_seller_cannot_access_or_modify_other_users_product()
    {
        $sellerA = User::factory()->create(['role' => 'seller']);
        $sellerB = User::factory()->create(['role' => 'seller']);
        
        $category = Category::firstOrCreate(['id' => 1], ['name' => 'Elektronik']);

        $productB = Product::create([
            'seller_id' => $sellerB->id,
            'title' => 'Produk Seller B',
            'slug' => 'produk-seller-b',
            'price' => 20000,
            'stock' => 2,
            'description' => 'Produk lain',
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($sellerA)->putJson(route('seller.products.update', $productB->id), [
            'title' => 'Hack Product',
            'slug' => 'hack-product',
            'price' => 5000,
            'stock' => 1,
            'category_id' => $category->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_image_upload_validation_primary_promotion_and_storage_cleanup()
    {
        Storage::fake('public');
        $seller = User::factory()->create(['role' => 'seller']);
        
        $category = Category::firstOrCreate(['id' => 1], ['name' => 'Elektronik']);
        
        $product = Product::create([
            'seller_id' => $seller->id,
            'title' => 'Produk Gambar',
            'slug' => 'produk-gambar',
            'price' => 25000,
            'stock' => 3,
            'description' => 'Produk dengan gambar',
            'category_id' => $category->id,
        ]);

        $image1 = UploadedFile::fake()->image('product1.jpg');
        $image2 = UploadedFile::fake()->image('product2.jpg');

        // Test Upload Gambar (Menggunakan prefix route seller.products.)
        $response = $this->actingAs($seller)->postJson(route('seller.products.images.store', $product->id), [
            'images' => [$image1, $image2],
            'primary_index' => 0,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('product_images', ['product_id' => $product->id, 'is_primary' => 1]);

        $second = $product->images()->orderBy('id')->skip(1)->firstOrFail();
        $primaryUrl = route('seller.products.images.primary', [$product, $second]);
        $this->actingAs(User::factory()->create())->patchJson($primaryUrl)->assertForbidden();
        $this->actingAs($seller)->patchJson($primaryUrl)->assertNoContent();
        $this->getJson(route('seller.products.images.index', $product))->assertOk()->assertJsonCount(2, 'data');
        $this->assertEquals($second->id, $product->images()->where('is_primary', true)->sole()->id);

        // Test Hapus Gambar & Pembersihan Storage
        $imageRecord = $product->images()->first();
        $response = $this->actingAs($seller)->deleteJson(route('seller.products.images.destroy', [$product->id, $imageRecord->id]));
        
        $response->assertStatus(200);
        Storage::disk('public')->assertMissing($imageRecord->path);
    }
}