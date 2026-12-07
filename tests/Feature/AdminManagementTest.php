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

    public function test_admin_login_ignores_marketplace_destination_and_can_logout(): void
    {
        $admin = $this->createAdmin();
        $this->withSession(['url.intended' => url('/cart')])
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        foreach (['/', '/produk', '/seller/products', '/cart', '/chat', '/orders', '/profile'] as $uri) {
            $this->get($uri)->assertRedirect(route('admin.dashboard'));
        }
        $this->get('/admin')->assertOk()->assertSee('Keluar');
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_cannot_read_or_submit_marketplace_actions(): void
    {
        $this->actingAs($this->createAdmin());
        $this->getJson('/api/products')->assertForbidden();
        $this->getJson('/api/cart')->assertForbidden();
        $this->postJson('/api/orders/checkout')->assertForbidden();
        $this->post('/seller/products')->assertForbidden();
        $this->postJson('/api/conversations')->assertForbidden();
    }

    public function test_admin_can_view_dashboard_summary(): void
    {
        $admin = $this->createAdmin();
        $this->createStudent();

        $response = $this->actingAs($admin)->getJson('/api/admin/dashboard');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'users' => ['total', 'active', 'pending', 'suspended'],
                    'products' => ['total', 'aktif', 'terjual', 'disembunyikan'],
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

        // Update status user
        $this->actingAs($admin)
            ->patchJson("/api/admin/users/{$student->id}/status", ['status' => 'pending'])
            ->assertOk();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'status' => 'pending']);

        $this->actingAs($admin)
            ->patchJson("/api/admin/users/{$student->id}/status", ['status' => 'suspended'])
            ->assertOk();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'status' => 'suspended']);

        // CRUD Kategori
        $catRes = $this->actingAs($admin)
            ->postJson('/api/admin/categories', ['name' => 'Elektronik Kampus'])
            ->assertCreated();
        $categoryId = $catRes->json('data.id');

        $this->actingAs($admin)
            ->patchJson("/api/admin/categories/{$categoryId}", ['name' => 'Gadget & Elektronik'])
            ->assertOk();

        $this->actingAs($admin)
            ->getJson('/api/admin/categories?per_page=10')
            ->assertOk()
            ->assertJsonStructure(['data', 'current_page', 'last_page', 'total']);

        // Moderasi Produk
        $product = Product::create([
            'seller_id' => $student->id,
            'category_id' => $categoryId,
            'title' => 'Kalkulator Scientific',
            'slug' => 'kalkulator-scientific',
            'description' => 'Masih mulus',
            'price' => 120000,
            'stock' => 1,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);

        // Kategori yang masih dipakai produk tidak boleh dihapus
        $this->actingAs($admin)
            ->deleteJson("/api/admin/categories/{$categoryId}")
            ->assertStatus(422);

        $this->actingAs($admin)
            ->patchJson("/api/admin/products/{$product->id}/status", ['status' => 'disembunyikan'])
            ->assertOk();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'disembunyikan']);

        // CRUD Meeting Point
        $mpRes = $this->actingAs($admin)
            ->postJson('/api/admin/meeting-points', [
                'name' => 'Lobby Perpustakaan',
                'description' => 'Kampus Pondok Labu',
                'is_active' => true,
            ])
            ->assertCreated();
        $mpId = $mpRes->json('data.id');

        $this->actingAs($admin)
            ->patchJson("/api/admin/meeting-points/{$mpId}", [
                'name' => 'Lobby Perpustakaan Utama',
                'description' => 'Kampus Pondok Labu',
                'is_active' => false,
            ])
            ->assertOk();

        $this->actingAs($admin)
            ->getJson('/api/admin/meeting-points?per_page=10')
            ->assertOk()
            ->assertJsonStructure(['data', 'current_page', 'last_page', 'total']);

        // Tindak lanjut Laporan
        $report = Report::create([
            'reporter_id' => $student->id,
            'product_id' => $product->id,
            'reason' => 'Informasi tidak sesuai',
            'detail' => 'Foto berbeda dengan deskripsi',
            'status' => 'pending',
        ]);
        $this->actingAs($admin)
            ->get("/admin/laporan/{$report->id}")
            ->assertOk();

        $this->actingAs($admin)
            ->getJson("/api/admin/reports/{$report->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $report->id);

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
    public function test_admin_cannot_delete_product_that_has_order_items(): void
    {
        $admin = $this->createAdmin();
        $seller = $this->createStudent();
        $buyer = $this->createStudent();
        $category = Category::create(['name' => 'Elektronik']);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Laptop Bekas',
            'slug' => 'laptop-bekas',
            'description' => 'Masih mulus',
            'price' => 3500000,
            'stock' => 1,
            'condition' => 'bekas',
            'status' => 'terjual',
        ]);

        $orderId = \Illuminate\Support\Facades\DB::table('orders')->insertGetId([
            'code' => 'ORD-TEST-001',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'status' => 'completed',
            'total_price' => 3500000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orderItemId = \Illuminate\Support\Facades\DB::table('order_items')->insertGetId([
            'order_id' => $orderId,
            'product_id' => $product->id,
            'product_title' => $product->title,
            'price' => 3500000,
            'quantity' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->deleteJson("/api/admin/products/{$product->id}");

        $response->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Produk yang sudah pernah masuk transaksi tidak dapat dihapus.',
            ]);

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('orders', ['id' => $orderId]);
        $this->assertDatabaseHas('order_items', ['id' => $orderItemId]);
    }
}
