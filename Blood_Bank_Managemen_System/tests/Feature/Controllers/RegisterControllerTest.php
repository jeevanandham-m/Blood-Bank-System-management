<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'user']);
    }

    public function test_register_page_can_be_displayed()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    public function test_user_can_register_with_valid_data()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $payload);

        $response->assertRedirect('/home');

        $this->assertDatabaseHas('users', [
            'email' => 'user@test.com',
        ]);

        $user = User::where('email', 'user@test.com')->first();

        $this->assertTrue(Hash::check('password123', $user->password));

        $this->assertTrue($user->hasRole('user'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_fails_with_invalid_data()
    {
        $response = $this->from('/register')->post('/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors([
            'name',
            'email',
            'password',
        ]);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_authenticated_user_cannot_access_register_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/register');

        $response->assertRedirect('/home');
    }
}
