<?php

namespace Tests\Feature\Inventory;

use Tests\TestCase;
use App\Models\User;
use App\Models\Donor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class BloodInventoryControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);
    }

    public function test_admin_can_view_inventory_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->get(route('inventory.index'));

        $response->assertStatus(200);
        $response->assertViewIs('inventory.view_inventory');
    }

    public function test_admin_can_open_add_inventory_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->get(route('inventory.create'));

        $response->assertStatus(200);
        $response->assertViewIs('inventory.add_inventory');
    }

    public function test_admin_can_store_blood_inventory_and_create_related_records()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $donor = Donor::factory()->create();

        $payload = [
            'donor_id'   => $donor->id,
            'blood_type' => 'A+',
            'quantity'   => 1,
        ];

        $response = $this->actingAs($admin)
            ->post(route('inventory.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blood_inventories', [
            'blood_type' => 'A+',
            'quantity' => 1,
            'status'  => 'available',
        ]);

        $this->assertDatabaseHas('donation_histories', [
            'donor_id' => $donor->id,
            'blood_type' => 'A+',
        ]);

        $this->assertNotNull($donor->fresh()->last_donation_date);
    }

    public function test_guest_cannot_access_inventory_pages()
    {
        $this->get(route('inventory.index'))
            ->assertRedirect('/login');

        $this->get(route('inventory.create'))
            ->assertRedirect('/login');
    }
}
