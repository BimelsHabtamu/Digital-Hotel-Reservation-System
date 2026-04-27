<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Enums\RoomStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeRoom(array $attrs = []): Room
    {
        return Room::factory()->create(array_merge(['status' => RoomStatus::Available, 'price' => 100], $attrs));
    }

    public function test_authenticated_user_can_create_booking(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $room = $this->makeRoom();

        $response = $this->actingAs($user)->postJson('/api/bookings', [
            'room_id'   => $room->id,
            'check_in'  => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'guests'    => 2,
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['id', 'room_id', 'check_in', 'check_out', 'total_price']);

        $this->assertDatabaseHas('bookings', ['room_id' => $room->id, 'user_id' => $user->id]);
    }

    public function test_guest_cannot_book_without_auth(): void
    {
        $room = $this->makeRoom();

        $this->postJson('/api/bookings', [
            'room_id'   => $room->id,
            'check_in'  => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'guests'    => 1,
        ])->assertStatus(401);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $room = $this->makeRoom();

        // First booking
        Booking::factory()->create([
            'room_id'   => $room->id,
            'check_in'  => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(5)->toDateString(),
            'status'    => 'confirmed',
        ]);

        // Overlapping second booking
        $this->actingAs($user)->postJson('/api/bookings', [
            'room_id'   => $room->id,
            'check_in'  => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(6)->toDateString(),
            'guests'    => 1,
        ])->assertStatus(422);
    }

    public function test_user_can_view_own_bookings(): void
    {
        $user = User::factory()->create();
        Booking::factory()->count(2)->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->getJson('/api/bookings')
             ->assertStatus(200)
             ->assertJsonCount(2, 'data');
    }

    public function test_user_cannot_view_other_users_bookings(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user2->id]);

        $this->actingAs($user1)
             ->getJson("/api/bookings/{$booking->id}")
             ->assertStatus(403);
    }

    public function test_admin_can_update_booking_status(): void
    {
        $admin   = User::factory()->create(['role' => 'admin']);
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
             ->patchJson("/api/bookings/{$booking->id}/status", ['status' => 'confirmed'])
             ->assertStatus(200);

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'confirmed']);
    }

    public function test_total_price_is_calculated_correctly(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $room = $this->makeRoom(['price' => 150]);

        $response = $this->actingAs($user)->postJson('/api/bookings', [
            'room_id'   => $room->id,
            'check_in'  => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(), // 3 nights
            'guests'    => 1,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['total_price' => '450.00']);
    }
}
