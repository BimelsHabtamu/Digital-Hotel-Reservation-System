<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use App\Enums\RoomStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    // ── Public endpoints ──────────────────────────────────────────────────────

    public function test_anyone_can_list_rooms(): void
    {
        Room::factory()->count(3)->create();

        $this->getJson('/api/rooms')
             ->assertStatus(200)
             ->assertJsonStructure(['data', 'meta']);
    }

    public function test_anyone_can_view_a_room(): void
    {
        $room = Room::factory()->create();

        $this->getJson("/api/rooms/{$room->id}")
             ->assertStatus(200)
             ->assertJsonFragment(['id' => $room->id]);
    }

    public function test_room_search_filters_by_price(): void
    {
        Room::factory()->create(['price' => 50]);
        Room::factory()->create(['price' => 200]);

        $this->getJson('/api/rooms/search?price_min=100&price_max=300')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data');
    }

    public function test_room_search_filters_by_type(): void
    {
        Room::factory()->create(['type' => 'single']);
        Room::factory()->create(['type' => 'suite']);

        $this->getJson('/api/rooms/search?room_type=suite')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data');
    }

    // ── Admin-only endpoints ──────────────────────────────────────────────────

    public function test_admin_can_create_room(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->postJson('/api/rooms', [
            'room_number' => '101',
            'type'        => 'single',
            'price'       => 99.99,
            'status'      => 'available',
            'max_adults'  => 2,
            'max_children'=> 1,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['room_number' => '101']);

        $this->assertDatabaseHas('rooms', ['room_number' => '101']);
    }

    public function test_receptionist_cannot_create_room(): void
    {
        $receptionist = User::factory()->create(['role' => 'receptionist']);

        $this->actingAs($receptionist)->postJson('/api/rooms', [
            'room_number' => '999',
            'type'        => 'single',
            'price'       => 50,
            'status'      => 'available',
        ])->assertStatus(403);
    }

    public function test_admin_can_update_room_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $room  = Room::factory()->create(['status' => RoomStatus::Available]);

        $this->actingAs($admin)
             ->patchJson("/api/rooms/{$room->id}/status", ['status' => 'maintenance'])
             ->assertStatus(200);

        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'status' => 'maintenance']);
    }

    public function test_admin_can_delete_room(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $room  = Room::factory()->create();

        $this->actingAs($admin)
             ->deleteJson("/api/rooms/{$room->id}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_guest_cannot_delete_room(): void
    {
        $guest = User::factory()->create(['role' => 'customer']);
        $room  = Room::factory()->create();

        $this->actingAs($guest)
             ->deleteJson("/api/rooms/{$room->id}")
             ->assertStatus(403);
    }
}
