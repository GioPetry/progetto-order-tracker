<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase; //resetto prima del test

    public function test_cannot_change_status_of_completed_order()
    {

        $user = User::factory()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_COMPLETED]);

        $response = $this->actingAs($user)
            ->patchJson("/api/orders/{$order->id}/status", [
                'status' => Order::STATUS_PENDING
            ]);

        $response->assertStatus(422);
        $this->assertEquals(Order::STATUS_COMPLETED, $order->fresh()->status);
    }
}
