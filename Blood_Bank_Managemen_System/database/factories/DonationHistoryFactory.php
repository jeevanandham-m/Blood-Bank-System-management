<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Donor;
use App\Models\DonationHistory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DonationHistory>
 */
class DonationHistoryFactory extends Factory
{
    protected $model = DonationHistory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_id' => Donor::factory(),
            'blood_type' => $this->faker->randomElement([
                'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'
            ]),
            'donation_date' => now()->subDays(rand(1, 30)),
        ];
    }
}
