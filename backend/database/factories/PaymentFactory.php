<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_id'     => Booking::factory(),
            'amount'         => $this->faker->randomFloat(2, 100, 2000),
            'method'         => PaymentMethod::Cash,
            'status'         => PaymentStatus::Pending,
            'transaction_id' => null,
            'paid_at'        => null,
        ];
    }

    public function paid(): static
    {
        return $this->state([
            'status'  => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);
    }

    public function stripe(): static
    {
        return $this->state([
            'method' => PaymentMethod::CreditCard,
            'status' => PaymentStatus::Paid,
            'paid_at'=> now(),
        ]);
    }
}
