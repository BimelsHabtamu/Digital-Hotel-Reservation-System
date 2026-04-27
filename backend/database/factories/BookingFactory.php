<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $checkIn  = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $checkOut = (clone $checkIn)->modify('+' . $this->faker->numberBetween(1, 7) . ' days');

        return [
            'user_id'     => User::factory(),
            'room_id'     => Room::factory(),
            'check_in'    => $checkIn->format('Y-m-d'),
            'check_out'   => $checkOut->format('Y-m-d'),
            'guests'      => $this->faker->numberBetween(1, 4),
            'total_price' => $this->faker->randomFloat(2, 100, 2000),
            'status'      => $this->faker->randomElement(['pending', 'confirmed', 'completed', 'cancelled']),
        ];
    }

    public function confirmed(): static
    {
        return $this->state(['status' => 'confirmed']);
    }

    public function completed(): static
    {
        return $this->state([
            'status'    => 'completed',
            'check_in'  => now()->subDays(7)->toDateString(),
            'check_out' => now()->subDays(2)->toDateString(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }
}
