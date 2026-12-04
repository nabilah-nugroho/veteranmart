<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MeetingPoint;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProfileAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_and_dashboard_endpoints(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
        $this->patchJson('/api/me', ['name' => 'Baru'])->assertStatus(401);
        $this->getJson('/api/dashboard/summary')->assertStatus(401);

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_fetch_their_profile_via_api(): void
    {
        $user = User::factory()->create([
            'name' => 'Muhammad Diyar Razaqa Aditya',
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
            'faculty' => 'Fakultas Ilmu Komputer',
            'study_program' => 'Sistem Informasi',
            'phone' => '081234567890',
        ]);

        $response = $this->actingAs($user)->getJson('/api/me');

        $response->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', 'Muhammad Diyar Razaqa Aditya')
            ->assertJsonPath('data.email', '2510514031@mahasiswa.upnvj.ac.id')
            ->assertJsonPath('data.nim', '2510514031')
            ->assertJsonPath('data.faculty', 'Fakultas Ilmu Komputer')
            ->assertJsonPath('data.study_program', 'Sistem Informasi');
    }

    public function test_authenticated_user_can_update_allowed_profile_fields(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
        ]);

        $response = $this->actingAs($user)->patchJson('/api/me', [
            'name' => 'Muhammad Diyar Razaqa',
            'phone' => '081299887766',
            'faculty' => 'Fakultas Ilmu Komputer',
            'study_program' => 'Sistem Informasi',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Perubahan berhasil disimpan.')
            ->assertJsonPath('data.name', 'Muhammad Diyar Razaqa')
            ->assertJsonPath('data.phone', '081299887766');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Muhammad Diyar Razaqa',
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
        ]);
    }

    public function test_user_cannot_modify_locked_email_or_nim(): void
    {
        $user = User::factory()->create([
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
        ]);

        $response = $this->actingAs($user)->patchJson('/api/me', [
            'name' => 'Diyar UPNVJ',
            'email' => 'hacker@gmail.com',
            'nim' => '9999999999',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'nim']);
    }

    public function test_authenticated_user_can_fetch_dashboard_summary_with_real_data_and_views(): void
    {
        $seller = User::factory()->create([
            'name' => 'Muhammad Diyar Razaqa Aditya',
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
            'role' => 'user',
        ]);

        $buyer = User::factory()->create([
            'email' => '2510514099@mahasiswa.upnvj.ac.id',
            'nim' => '2510514099',
            'role' => 'user',
        ]);

        $category = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik-' . Str::random(5),
        ]);

        $meetingPoint = MeetingPoint::query()->create([
            'name' => 'Kantin FIK UPNVJ',
            'location' => 'Kampus Pondok Labu',
            'is_active' => true,
        ]);

        // 2 produk aktif + 1 produk nonaktif milik seller
        $activeProduct1 = Product::query()->create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Kalkulator Scientific Casio',
            'slug' => 'kalkulator-casio-' . Str::random(5),
            'description' => 'Kondisi mulus siap pakai kuliah',
            'price' => 125000,
            'stock' => 4,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);

        $activeProduct2 = Product::query()->create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Buku Algoritma & Pemrograman',
            'slug' => 'buku-algoritma-' . Str::random(5),
            'description' => 'Edisi terbaru lengkap',
            'price' => 75000,
            'stock' => 2,
            'condition' => 'baru',
            'status' => 'aktif',
        ]);

        Product::query()->create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Draft Produk Lama',
            'slug' => 'draft-produk-' . Str::random(5),
            'description' => 'Belum tayang',
            'price' => 50000,
            'stock' => 1,
            'condition' => 'bekas',
            'status' => 'nonaktif',
        ]);

        if (Schema::hasTable('favorites')) {
            DB::table('favorites')->insert([
                'user_id' => $seller->id,
                'product_id' => $activeProduct1->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 1 order selesai (completed) dengan 2 item terjual
        $completedOrder = Order::query()->create([
            'code' => 'ORD-2026-0001',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'meeting_point_id' => $meetingPoint->id,
            'status' => 'completed',
            'total_price' => 250000,
        ]);

        OrderItem::query()->create([
            'order_id' => $completedOrder->id,
            'product_id' => $activeProduct1->id,
            'product_title' => $activeProduct1->title,
            'price' => 125000,
            'quantity' => 2,
        ]);

        // 1 order berjalan (processing) dengan 1 item
        $activeOrder = Order::query()->create([
            'code' => 'ORD-2026-0002',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'meeting_point_id' => $meetingPoint->id,
            'status' => 'processing',
            'total_price' => 75000,
        ]);

        OrderItem::query()->create([
            'order_id' => $activeOrder->id,
            'product_id' => $activeProduct2->id,
            'product_title' => $activeProduct2->title,
            'price' => 75000,
            'quantity' => 1,
        ]);

        $this->actingAs($seller)
            ->getJson('/api/dashboard/summary')
            ->assertOk()
            ->assertJsonPath('data.stats.products_count', 2)
            ->assertJsonPath('data.stats.favorites_count', Schema::hasTable('favorites') ? 1 : 0)
            ->assertJsonPath('data.stats.transactions_count', 2)
            ->assertJsonPath('data.stats.active_orders_count', 1)
            ->assertJsonPath('data.stats.sold_products_count', 2)
            ->assertJsonCount(2, 'data.recent_orders');

        $dashboardResponse = $this->actingAs($seller)->get('/dashboard');
        $dashboardResponse->assertOk()
            ->assertSee('Kalkulator Scientific Casio')
            ->assertSee('Buku Algoritma &amp; Pemrograman', false);

        if (Route::has('products.create') || Route::has('seller.products.create')) {
            $dashboardResponse->assertSee('+ Jual Produk');
        }

        $this->actingAs($seller)->get('/profile')->assertOk();
        $this->actingAs($seller)->get('/profile/edit')->assertOk();
    }

    public function test_admin_does_not_see_sell_product_actions_on_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin VeteranMart',
            'email' => 'admin@upnvj.ac.id',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('+ Jual Produk')
            ->assertDontSee('Lihat produk saya');
    }
}