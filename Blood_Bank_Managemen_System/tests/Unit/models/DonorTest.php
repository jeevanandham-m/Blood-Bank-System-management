<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Donor;
use App\Models\User;
use App\Models\DonationHistory;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DonorTest extends TestCase
{
    use RefreshDatabase;

    public function test_donor_model_can_be_created()
    {
        $donor = Donor::factory()->create();

        $this->assertInstanceOf(Donor::class, $donor);
    }

    public function test_donor_fillable_attributes_work()
    {
        $donor = Donor::factory()->create([
            'donor_name' => 'jeeva',
            'blood_type' => 'O+',
            'location' => 'dinidgul',
        ]);

        $this->assertEquals('jeeva', $donor->donor_name);
        $this->assertEquals('O+', $donor->blood_type);
        $this->assertEquals('dinidgul', $donor->location);
    }

    public function test_appointment_date_is_casted_to_date()
    {
        $donor = Donor::factory()->create([
            'appointment_date' => now(),
        ]);

        $this->assertInstanceOf(
            Carbon::class,
            $donor->appointment_date
        );
    }

    public function test_donor_belongs_to_a_user()
    {
        $user = User::factory()->create();
        $donor = Donor::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertInstanceOf(User::class, $donor->user);
        $this->assertEquals($user->id, $donor->user->id);
    }

    public function test_donor_has_many_donation_histories()
    {
        $donor = Donor::factory()->create();

        DonationHistory::factory()->count(2)->create([
            'donor_id' => $donor->id,
        ]);

        $this->assertCount(2, $donor->donationHistories);
    }
}
