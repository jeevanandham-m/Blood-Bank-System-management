<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BloodRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_blood_request_model_can_be_created()
    {
        $request = BloodRequest::factory()->create();

        $this->assertInstanceOf(BloodRequest::class, $request);
    }

    public function test_blood_request_fillable_attributes_work()
    {
        $request = BloodRequest::factory()->create([
            'requested_blood_type' => 'AB+',
            'quantity' => 3,
            'location' => 'Dinidgul',
            'request_status' => 'pending',
        ]);

        $this->assertEquals('AB+', $request->requested_blood_type);
        $this->assertEquals(3, $request->quantity);
        $this->assertEquals('Dinidgul', $request->location);
        $this->assertEquals('pending', $request->request_status);
    }
    
    public function test_quantity_is_casted_to_integer()
    {
        $request = BloodRequest::factory()->create([
            'quantity' => '5',
        ]);

        $this->assertIsInt($request->quantity);
        $this->assertEquals(5, $request->quantity);
    }

    public function test_blood_request_belongs_to_a_user()
    {
        $user = User::factory()->create();

        $request = BloodRequest::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertInstanceOf(User::class, $request->user);
        $this->assertEquals($user->id, $request->user->id);
    }
}
