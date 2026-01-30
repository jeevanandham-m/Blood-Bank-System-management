<?php

namespace Tests\Feature\BloodRequest;

use Tests\TestCase;
use App\Models\User;
use App\Models\BloodRequest;
use App\Models\BloodInventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class BloodRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'admin']);
    }

    public function test_user_can_view_blood_request_form()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->get(route('blood-request.create'));

        $response->assertStatus(200);
    }

    public function test_user_can_submit_blood_request()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->post(route('blood-request.store'), [
                'requested_blood_type' => 'O+',
                'quantity' => 2,
                'location' => 'Chennai',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('blood_requests', [
            'user_id' => $user->id,
            'requested_blood_type' => 'O+',
            'quantity' => 2,
        ]);
    }

    public function test_guest_cannot_submit_blood_request()
    {
        $response = $this->post(route('blood-request.store'), []);

        $response->assertRedirect('/login');
    }

    public function test_user_can_view_own_blood_request_history()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        BloodRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('blood-request.history'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_pending_blood_requests()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->get(route('blood-requests.view'));

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_blood_request_when_inventory_is_available()
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $request = BloodRequest::factory()->create([
            'requested_blood_type' => 'A+',
            'quantity' => 2,
            'request_status' => 'pending',
        ]);

        BloodInventory::factory()->count(2)->create([
            'blood_type' => 'A+',
            'status' => 'available',
            'expires_at' => now()->addDays(10),
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('blood-requests.approve', $request));

        $response->assertRedirect();

        $this->assertDatabaseHas('blood_requests', [
            'id' => $request->id,
            'request_status' => 'approved',
        ]);

        $this->assertDatabaseHas('blood_inventories', [
            'blood_type' => 'A+',
            'status' => 'used',
        ]);
    }

    public function test_admin_can_reject_blood_request()
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $request = BloodRequest::factory()->create([
            'request_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('blood-requests.reject', $request));

        $response->assertRedirect();

        $this->assertDatabaseHas('blood_requests', [
            'id' => $request->id,
            'request_status' => 'rejected',
        ]);
    }

    public function test_normal_user_cannot_access_admin_blood_request_routes()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->get(route('blood-requests.view'));

        $response->assertStatus(403);
    }
}
