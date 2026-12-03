<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeetingPoint;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }

    private function createStudent(): User
    {
        return User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }

    public function test_non_admin_user_cannot_access_admin_pages_or_api(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($student)->getJson('/api/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_access_all_admin_pages(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk();
        $this->actingAs($admin)->get('/admin/produk')->assertOk();
        $this->actingAs($admin)->get('/admin/kategori')->assertOk();
        $this->actingAs($admin)->get('/admin/meeting-point')->assertOk();
        $this->actingAs($admin)->get('/admin/laporan')->assertOk();
    }

    public function test_admin_can_view_dashboard_summary(): void
    {
        $admin = $this->createAdmin();
        $this->createStudent();

        $response = $this->actingAs($admin)->getJson('/api/admin/dashboard');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'users' => ['total', 'active', 'suspended'],
                    'products' => ['total', 'available', 'sold'],
                    'categories' => ['total'],
                    'meeting_points' => ['total', 'active'],
                    'orders' => ['total'],
                    'reports' => ['total', 'pending'],
                    'recent_reports',
                ],
            ]);
    }

    public function test_admin_can_manage_users_products_categories_meeting_points_and_reports(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        // 1. Update status user
        $this->actingAs($admin)
            ->patchJson("/api/admin/users/{$student->id}/status", ['status' => 'suspended'])
            ->assertOk();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'status' => 'suspended']);

        // 2. CRUD Kategori
        $catRes = $this->actingAs($admin)
            ->postJson('/api/admin/categories', ['name' => 'Elektronik Kampus'])
            ->assertCreated();
        $categoryId = $catRes->json('data.id');

        $this->actingAs($admin)
            ->putJson("/api/admin/categories/{$categoryId}", ['name' => 'Gadget & Elektronik'])
            ->assertOk();

        // 3. Moderasi Produk
        $product = Product::create([
            'seller_id' => $student->id,
            'category_id' => $categoryId,
            'title' => 'Kalkulator Scientific',
            'slug' => 'kalkulator-scientific',
            'description' => 'Masih mulus',
            'price' => 120000,
            'stock' => 1,
            'condition' => 'used',
            'status' => 'available',
        ]);

        // Kategori yang masih dipakai produk tidak boleh dihapus
        $this->actingAs($admin)
            ->deleteJson("/api/admin/categories/{$categoryId}")
            ->assertStatus(422);

        $this->actingAs($admin)
            ->patchJson("/api/admin/products/{$product->id}/status", ['status' => 'archived'])
            ->assertOk();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'archived']);

        // 4. CRUD Meeting Point
        $mpRes = $this->actingAs($admin)
            ->postJson('/api/admin/meeting-points', [
                'name' => 'Lobby Perpustakaan',
                'description' => 'Kampus Pondok Labu',
                'is_active' => true,
            ])
            ->assertCreated();
        $mpId = $mpRes->json('data.id');

        $this->actingAs($admin)
            ->putJson("/api/admin/meeting-points/{$mpId}", [
                'name' => 'Lobby Perpustakaan Utama',
                'description' => 'Kampus Pondok Labu',
                'is_active' => false,
            ])
            ->assertOk();

        // 5. Tindak lanjut Laporan
        $report = Report::create([
            'reporter_id' => $student->id,
            'product_id' => $product->id,
            'reason' => 'Informasi tidak sesuai',
            'detail' => 'Foto berbeda dengan deskripsi',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patchJson("/api/admin/reports/{$report->id}/status", ['status' => 'resolved'])
            ->assertOk();
        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'resolved',
            'handled_by' => $admin->id,
        ]);

        // Hapus produk, kategori kosong, dan meeting point
        $this->actingAs($admin)->deleteJson("/api/admin/products/{$product->id}")->assertOk();
        $this->actingAs($admin)->deleteJson("/api/admin/categories/{$categoryId}")->assertOk();
        $this->actingAs($admin)->deleteJson("/api/admin/meeting-points/{$mpId}")->assertOk();
    }
}