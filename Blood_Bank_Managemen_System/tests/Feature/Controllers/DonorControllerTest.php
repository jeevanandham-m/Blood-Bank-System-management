<?php

namespace Tests\Feature\Donor;

use Tests\TestCase;
use App\Models\User;
use App\Models\Donor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class DonorControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'admin']);
    }

    public function test_authenticated_user_can_view_donor_form()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get(route('donor.create'));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_submit_donor_request()
    {
        Mail::fake();

        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->post(route('donor.store'), [
            'donor_name' => 'hari',
            'contact_number' => '9876543210',
            'blood_type' => 'O+',
            'location' => 'dinidgul',
            'health_assessment' => [
                'bp' => 'normal',
                'diabetes' => false,
            ],
            'appointment_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('donor.thank'));

        $this->assertDatabaseHas('donors', [
            'user_id' => $user->id,
            'approval_status' => 'pending',
        ]);
    }

    public function test_guest_cannot_submit_donor_request()
    {
        $response = $this->post(route('donor.store'), []);

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_pending_donor_requests()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('donor.donor_request'));

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_donor_request()
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $donor = Donor::factory()->create([
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('donor.approve', $donor));

        $response->assertRedirect(route('donor.donor_request'));

        $this->assertDatabaseHas('donors', [
            'id' => $donor->id,
            'approval_status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_donor_request()
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $donor = Donor::factory()->create([
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('donor.reject', $donor));

        $response->assertRedirect(route('donor.donor_request'));

        $this->assertDatabaseHas('donors', [
            'id' => $donor->id,
            'approval_status' => 'rejected',
        ]);
    }

    public function test_normal_user_cannot_access_admin_donor_routes()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get(route('donor.donor_request'));

        $response->assertStatus(403);
    }
}
