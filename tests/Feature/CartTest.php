<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_cart(): void
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create(['user_id' => $user->id]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/cart');

        $response->assertStatus(200);
        $response->assertSee($cart->property->title);
    }

    public function test_user_can_add_property_to_cart(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/cart/add/{$property->id}", [
                'order_type' => 'booking',
                'start_date' => now()->addDays(1)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'property_id' => $property->id,
            'order_type' => 'booking'
        ]);
    }

    public function test_user_can_remove_item_from_cart(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();
        $cart = Cart::factory()->create([
            'user_id' => $user->id,
            'property_id' => $property->id
        ]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->delete("/cart/remove/{$cart->id}", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_user_can_clear_cart(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();
        Cart::factory()->create([
            'user_id' => $user->id,
            'property_id' => $property->id
        ]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->delete('/cart/clear', [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('carts', ['user_id' => $user->id]);
    }

    public function test_cart_shows_correct_total(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'booking_price' => 100000,
            'rental_price' => 200000,
            'purchase_price' => 300000
        ]);
        Cart::factory()->create([
            'user_id' => $user->id,
            'property_id' => $property->id,
            'order_type' => 'purchase'
        ]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/cart');

        $response->assertStatus(200);
        $response->assertSee('300000'); // Total amount
    }

    public function test_user_cannot_add_unavailable_property_to_cart(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'unavailable']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/cart/add/{$property->id}", [
                'order_type' => 'purchase',
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('carts', [
            'user_id' => $user->id,
            'property_id' => $property->id
        ]);
    }
} 