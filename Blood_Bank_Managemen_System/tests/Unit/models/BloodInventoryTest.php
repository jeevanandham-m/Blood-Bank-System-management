<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\BloodInventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

class BloodInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_blood_inventory_model_can_be_created()
    {
        $inventory = BloodInventory::factory()->create();

        $this->assertInstanceOf(BloodInventory::class, $inventory);
    }

    public function test_blood_inventory_fillable_attributes_work()
    {
        $inventory = BloodInventory::factory()->create([
            'blood_type' => 'B+',
            'quantity' => 5,
            'status' => 'available',
        ]);

        $this->assertEquals('B+', $inventory->blood_type);
        $this->assertEquals(5, $inventory->quantity);
        $this->assertEquals('available', $inventory->status);
    }

    public function test_donated_at_is_casted_to_date()
    {
        $inventory = BloodInventory::factory()->create([
            'donated_at' => now(),
        ]);

        $this->assertInstanceOf(
            Carbon::class,
            $inventory->donated_at
        );
    }

    public function test_expires_at_is_casted_to_date()
    {
        $inventory = BloodInventory::factory()->create([
            'expires_at' => now()->addDays(30),
        ]);

        $this->assertInstanceOf(
            Carbon::class,
            $inventory->expires_at
        );
    }
}
