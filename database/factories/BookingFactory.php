<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'check_in_date' => today()->addDays(10)->toDateString(),
            'check_out_date' => today()->addDays(12)->toDateString(),
            'guests' => 1,
            'total_price' => 100,
            'status' => BookingStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => BookingStatus::Approved]);
    }

    public function declined(): static
    {
        return $this->state(['status' => BookingStatus::Declined]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => BookingStatus::Cancelled]);
    }

    public function staying(string $checkIn, string $checkOut): static
    {
        return $this->state(['check_in_date' => $checkIn, 'check_out_date' => $checkOut]);
    }
}
