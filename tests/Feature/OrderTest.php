<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_orders(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/orders');

        $response->assertStatus(200);
        $response->assertSee($order->property->title);
    }

    public function test_user_can_create_booking_order(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/properties/{$property->id}/order", [
                'order_type' => 'booking',
                'start_date' => now()->addDays(1)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'property_id' => $property->id,
            'order_type' => 'booking',
            'status' => 'pending'
        ]);
    }

    public function test_user_can_create_rental_order(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/properties/{$property->id}/order", [
                'order_type' => 'rental',
                'lease_duration' => 12,
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'property_id' => $property->id,
            'order_type' => 'rental',
            'lease_duration' => 12,
            'status' => 'pending'
        ]);
    }

    public function test_user_can_create_purchase_order(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/properties/{$property->id}/order", [
                'order_type' => 'purchase',
                'wallet_address' => '0x1234567890abcdef',
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'property_id' => $property->id,
            'order_type' => 'purchase',
            'wallet_address' => '0x1234567890abcdef',
            'status' => 'pending'
        ]);
    }

    public function test_user_can_cancel_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending'
        ]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/orders/{$order->id}/cancel", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'canceled'
        ]);
    }

    public function test_admin_can_approve_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create(['status' => 'pending']);

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/admin/orders/{$order->id}/approve", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'approved'
        ]);
    }

    public function test_admin_can_reject_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create(['status' => 'pending']);

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/admin/orders/{$order->id}/reject", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'rejected'
        ]);
    }
} 