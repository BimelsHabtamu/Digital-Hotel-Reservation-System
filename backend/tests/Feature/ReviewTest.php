<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_review_for_completed_booking(): void
    {
        $user    = User::factory()->create(['role' => 'customer']);
        $room    = Room::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'status'  => 'completed',
        ]);

        $this->actingAs($user)->postJson('/api/reviews', [
            'booking_id' => $booking->id,
            'rating'     => 5,
            'comment'    => 'Excellent stay!',
        ])->assertStatus(201);

        $this->assertDatabaseHas('reviews', ['booking_id' => $booking->id, 'rating' => 5]);
    }

    public function test_user_cannot_review_pending_booking(): void
    {
        $user    = User::factory()->create(['role' => 'customer']);
        $room    = Room::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'status'  => 'pending',
        ]);

        $this->actingAs($user)->postJson('/api/reviews', [
            'booking_id' => $booking->id,
            'rating'     => 4,
        ])->assertStatus(422);
    }

    public function test_user_cannot_review_someone_elses_booking(): void
    {
        $user1   = User::factory()->create();
        $user2   = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user2->id, 'status' => 'completed']);

        $this->actingAs($user1)->postJson('/api/reviews', [
            'booking_id' => $booking->id,
            'rating'     => 3,
        ])->assertStatus(403);
    }

    public function test_admin_can_approve_review(): void
    {
        $admin  = User::factory()->create(['role' => 'admin']);
        $review = Review::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
             ->putJson("/api/admin/reviews/{$review->id}/approve")
             ->assertStatus(200);

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'status' => 'approved']);
    }

    public function test_admin_can_reject_review_with_note(): void
    {
        $admin  = User::factory()->create(['role' => 'admin']);
        $review = Review::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
             ->putJson("/api/admin/reviews/{$review->id}/reject", [
                 'admin_note' => 'Inappropriate content',
             ])->assertStatus(200);

        $this->assertDatabaseHas('reviews', [
            'id'         => $review->id,
            'status'     => 'rejected',
            'admin_note' => 'Inappropriate content',
        ]);
    }

    public function test_public_can_list_approved_reviews(): void
    {
        Review::factory()->count(2)->create(['status' => 'approved']);
        Review::factory()->create(['status' => 'pending']);

        $response = $this->getJson('/api/reviews');
        $response->assertStatus(200);
        // Only approved reviews should be visible publicly
        collect($response->json('data'))->each(
            fn($r) => $this->assertEquals('approved', $r['status'])
        );
    }
}
