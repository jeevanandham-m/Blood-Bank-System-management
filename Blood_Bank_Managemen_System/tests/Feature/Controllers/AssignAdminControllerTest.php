<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AssignAdminControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'superadmin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_superadmin_can_view_create_admin_page()
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole('superadmin');

        $response = $this->actingAs($superadmin)
            ->get(route('admin.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.create');
    }

    public function test_superadmin_can_create_admin_user()
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole('superadmin');

        $payload = [
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($superadmin)
            ->post(route('admin.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'admin@test.com',
        ]);

        $admin = User::where('email', 'admin@test.com')->first();

        $this->assertTrue(Hash::check('password123', $admin->password));

        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_non_superadmin_cannot_access_create_admin_page()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)
            ->get(route('admin.create'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_admin_creation()
    {
        $this->get(route('admin.create'))
            ->assertRedirect('/login');

        $this->post(route('admin.store'), [])
            ->assertRedirect('/login');
    }
}
