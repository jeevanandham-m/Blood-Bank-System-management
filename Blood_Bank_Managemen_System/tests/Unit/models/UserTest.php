<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_model_can_be_created()
    {
        $user = new User();

        $this->assertInstanceOf(User::class, $user);
    }

    public function test_user_fillable_attributes()
    {
        $user = new User([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'test@123'
        ]);

        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
    }

    public function test_password_is_hashed()
    {
        $user = User::factory()->create([
            'password' => 'mypassword'
        ]);

        $this->assertTrue(
            Hash::check('mypassword', $user->password)
        );
    }

    public function test_user_can_have_role()
    {
        $role = Role::create(['name' => 'admin']);

        $user = User::factory()->create();
        $user->assignRole('admin');

        $this->assertTrue($user->hasRole('admin'));
    }
}
