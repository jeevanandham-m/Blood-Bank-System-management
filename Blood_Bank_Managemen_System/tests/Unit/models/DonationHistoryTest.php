<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\DonationHistory;
use App\Models\Donor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

class DonationHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_donation_history_model_can_be_created()
    {
        $history = DonationHistory::factory()->create();

        $this->assertInstanceOf(DonationHistory::class, $history);
    }

    public function test_donation_history_fillable_attributes_work()
    {
        $history = DonationHistory::factory()->create([
            'blood_type' => 'A+',
        ]);

        $this->assertEquals('A+', $history->blood_type);
    }

    public function test_donation_date_is_casted_to_date()
    {
        $history = DonationHistory::factory()->create([
            'donation_date' => now(),
        ]);

        $this->assertInstanceOf(
            Carbon::class,
            $history->donation_date
        );
    }

    public function test_donation_history_belongs_to_a_donor()
    {
        $donor = Donor::factory()->create();

        $history = DonationHistory::factory()->create([
            'donor_id' => $donor->id,
        ]);

        $this->assertInstanceOf(Donor::class, $history->donor);
        $this->assertEquals($donor->id, $history->donor->id);
    }
}
