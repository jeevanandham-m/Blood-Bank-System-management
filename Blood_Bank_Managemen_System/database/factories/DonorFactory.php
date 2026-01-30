<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donor>
 */
class DonorFactory extends Factory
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
            'donor_name' => $this->faker->name,
            'contact_number' => $this->faker->phoneNumber,
            'blood_type' => 'O+',
            'location' => $this->faker->city,
            'appointment_date' => now(),
            'approval_status' => 'pending',
            'last_donation_date' => now()->subMonths(3),
        ];
    }
}
