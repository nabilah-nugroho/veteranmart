<?php

namespace Tests\Feature;

use App\Models\MeetingPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeetingPointApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_fetch_active_meeting_points(): void
    {
        $user = User::factory()->create();

        $activePoint = MeetingPoint::create([
            'name'        => 'Perpustakaan Pusat',
            'description' => 'Lantai 1 lobby',
            'is_active'   => true,
        ]);

        $inactivePoint = MeetingPoint::create([
            'name'        => 'Gedung Lama',
            'description' => 'Ditutup sementara',
            'is_active'   => false,
        ]);

        $this->actingAs($user)
            ->getJson('/api/meeting-points')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => $activePoint->name])
            ->assertJsonMissing(['name' => $inactivePoint->name]);
    }
}