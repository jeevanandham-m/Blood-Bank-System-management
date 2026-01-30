<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BloodInventory>
 */
class BloodInventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'blood_type' => 'O+',
            'quantity' => 10,
            'donated_at' => now(),
            'expires_at' => now()->addDays(35),
            'status' => 'available',
        ];
    }
}
