<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_with_a_valid_nim_email(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => '2510514999@mahasiswa.upnvj.ac.id',
            'phone' => '081234567899',
            'nim' => '2510514999',
            'faculty' => 'Fakultas Demo',
            'study_program' => 'Informatika',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', '2510514999@mahasiswa.upnvj.ac.id')->firstOrFail();

        $response->assertRedirect(route('verification.notice'));
        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame('pending', $user->status);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_staff_can_register_with_an_upnvj_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Dosen Demo',
            'email' => 'dosen.testing@upnvj.ac.id',
            'phone' => '081234567898',
            'faculty' => 'Fakultas Demo',
            'study_program' => 'Program Studi Demo',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', [
            'email' => 'dosen.testing@upnvj.ac.id',
            'role' => 'dosen',
            'status' => 'pending',
        ]);
    }

    public function test_invalid_email_domain_cannot_register(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'User Tidak Valid',
            'email' => 'user@gmail.com',
            'phone' => '081234567897',
            'nim' => '2510514998',
            'faculty' => 'Fakultas Demo',
            'study_program' => 'Informatika',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register')->assertSessionHasErrors('email');
    }

    public function test_verified_user_becomes_active(): void
    {
        $user = User::factory()->create([
            'email' => '2510514888@mahasiswa.upnvj.ac.id',
            'email_verified_at' => null,
            'status' => 'pending',
        ]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(10),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post('/login', [
                'email' => 'unknown@upnvj.ac.id',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'unknown@upnvj.ac.id',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_registration_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/register', [
                'name' => 'User Demo',
                'email' => "2510514{$attempt}00@mahasiswa.upnvj.ac.id",
                'phone' => "08123456{$attempt}00",
                'nim' => "2510514{$attempt}00",
                'faculty' => 'Fakultas Demo',
                'study_program' => 'Informatika',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);
        }

        $this->post('/register', [
            'name' => 'User Terlambat',
            'email' => '2510514999@mahasiswa.upnvj.ac.id',
            'phone' => '081234567896',
            'nim' => '2510514999',
            'faculty' => 'Fakultas Demo',
            'study_program' => 'Informatika',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(429);
    }
}
