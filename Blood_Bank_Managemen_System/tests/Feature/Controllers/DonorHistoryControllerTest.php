<?php

namespace Tests\Feature\DonorHistory;

use Tests\TestCase;
use App\Models\User;
use App\Models\Donor;
use App\Models\DonationHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class DonorHistoryControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_authenticated_donor_can_view_donation_history()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $donor = Donor::factory()->create([
            'user_id' => $user->id,
        ]);

        DonationHistory::factory()->count(3)->create([
            'donor_id' => $donor->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('donor.history'));

        $response->assertStatus(200);
        $response->assertViewIs('donor.history');
        $response->assertViewHas('histories');
        $response->assertViewHas('donor');
    }

    public function test_non_donor_page_is_accessible()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->get(route('donor.history.not-donor'));

        $response->assertStatus(200);
        $response->assertViewIs('donor.not-donor');
    }

    public function test_authenticated_user_who_is_not_donor_is_redirected()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->get(route('donor.history'));

        $response->assertRedirect(route('donor.history.not-donor'));
    }

}
