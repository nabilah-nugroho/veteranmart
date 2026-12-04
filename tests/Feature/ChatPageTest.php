<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_chat_page_requires_login(): void
    {
        $this->get('/chat')->assertRedirect('/login');
    }

    public function test_verified_user_can_open_chat_page(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get('/chat')
            ->assertOk()
            ->assertSee('Pesan akan muncul di sini.')
            ->assertSee('data-chat-app', false)
            ->assertSee('data-conversation-list', false);
    }
}
