<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_cash_payment(): void
    {
        $user    = User::factory()->create(['role' => 'customer']);
        $room    = Room::factory()->create(['price' => 100]);
        $booking = Booking::factory()->create([
            'user_id'     => $user->id,
            'room_id'     => $room->id,
            'total_price' => 300,
            'status'      => 'pending',
        ]);

        $this->actingAs($user)->postJson('/api/payments', [
            'booking_id' => $booking->id,
            'method'     => 'cash',
            'amount'     => 300,
        ])->assertStatus(201)
          ->assertJsonFragment(['method' => 'cash', 'status' => 'pending']);
    }

    public function test_admin_can_confirm_cash_payment(): void
    {
        $admin   = User::factory()->create(['role' => 'admin']);
        $payment = Payment::factory()->create(['method' => 'cash', 'status' => 'pending']);

        $this->actingAs($admin)
             ->postJson("/api/payments/{$payment->id}/confirm")
             ->assertStatus(200);

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
    }

    public function test_admin_can_refund_payment(): void
    {
        $admin   = User::factory()->create(['role' => 'admin']);
        $payment = Payment::factory()->create(['status' => 'paid']);

        $this->actingAs($admin)
             ->postJson("/api/payments/{$payment->id}/refund")
             ->assertStatus(200);

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'refunded']);
    }

    public function test_receptionist_cannot_refund_payment(): void
    {
        $receptionist = User::factory()->create(['role' => 'receptionist']);
        $payment      = Payment::factory()->create(['status' => 'paid']);

        $this->actingAs($receptionist)
             ->postJson("/api/payments/{$payment->id}/refund")
             ->assertStatus(403);
    }

    public function test_user_can_view_own_payments(): void
    {
        $user    = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);
        Payment::factory()->create(['booking_id' => $booking->id]);

        $this->actingAs($user)
             ->getJson('/api/payments')
             ->assertStatus(200);
    }
}
