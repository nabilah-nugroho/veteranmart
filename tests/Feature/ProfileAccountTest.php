<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        require base_path('routes/features/account.php');
    }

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

    public function test_authenticated_user_can_fetch_dashboard_summary_and_views(): void
    {
        $user = User::factory()->create([
            'name' => 'Muhammad Diyar Razaqa Aditya',
            'email' => '2510514031@mahasiswa.upnvj.ac.id',
            'nim' => '2510514031',
        ]);

        $this->actingAs($user)
            ->getJson('/api/dashboard/summary')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'stats' => [
                        'products_count',
                        'favorites_count',
                        'transactions_count',
                        'active_orders_count',
                        'sold_products_count',
                    ],
                    'recent_orders',
                ],
            ]);

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/profile')->assertOk();
        $this->actingAs($user)->get('/profile/edit')->assertOk();
    }
}