<?php

namespace Tests\Feature;

use App\Http\Requests\ProductRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Membuat rute sementara khusus di dalam environment test
        Route::post('/test-product-validation', function (ProductRequest $request) {
            return response()->json(['success' => true], 200);
        });
    }

    public function test_product_validation_fails_when_fields_are_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post('/test-product-validation', []);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'success',
            'message',
            'errors' => [
                'name',
                'category_id',
                'price',
                'stock',
            ]
        ]);
    }

    public function test_product_validation_fails_when_price_is_not_numeric(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post('/test-product-validation', [
                             'name'  => 'Buku Kalkulus',
                             'price' => 'seratus ribu',
                             'stock' => 5,
                         ]);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'success',
            'message',
            'errors' => ['price']
        ]);
    }

    public function test_product_validation_fails_when_file_is_not_an_image(): void
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('dokumen.pdf', 500);

        $response = $this->actingAs($user)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post('/test-product-validation', [
                             'name'  => 'Buku Kalkulus',
                             'image' => $file,
                         ]);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'success',
            'message',
            'errors' => ['image']
        ]);
    }
}