<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;

class PropertyTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_properties_index_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/properties');

        $response->assertStatus(200);
    }

    public function test_property_can_be_filtered_by_location(): void
    {
        $user = User::factory()->create();
        $property1 = Property::factory()->create(['location' => 'New York']);
        $property2 = Property::factory()->create(['location' => 'Los Angeles']);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/prodashboard?location=New York');

        $response->assertSee($property1->title);
        $response->assertDontSee($property2->title);
    }

    public function test_property_can_be_filtered_by_price_range(): void
    {
        $user = User::factory()->create();
        $property1 = Property::factory()->create(['purchase_price' => 100000]);
        $property2 = Property::factory()->create(['purchase_price' => 500000]);

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get('/prodashboard?price_min=400000&price_max=600000');

        $response->assertSee($property2->title);
        $response->assertDontSee($property1->title);
    }

    public function test_property_can_be_favorited(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/properties/{$property->id}/favorite", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertTrue($user->favorites()->where('properties.id', $property->id)->exists());
    }

    public function test_property_details_can_be_viewed(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create();

        $response = $this
            ->actingAs($user)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->get("/properties/{$property->id}");

        $response->assertStatus(200);
        $response->assertSee($property->title);
        $response->assertSee($property->description);
    }

    public function test_admin_can_create_property(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Storage::fake('public');

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post('/admin/properties', [
                'title' => 'Test Property',
                'description' => 'Test Description',
                'location' => 'Test Location',
                'type' => 'apartment',
                'listing_type' => 'purchase',
                'status' => 'available',
                'booking_price' => 100000,
                'rental_price' => 200000,
                'purchase_price' => 300000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 100,
                'parking' => 1,
                'image' => UploadedFile::fake()->image('property.jpg'),
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('properties', [
            'title' => 'Test Property',
            'description' => 'Test Description',
            'location' => 'Test Location',
            'status' => 'available'
        ]);
    }

    public function test_admin_can_update_property(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create();

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->put("/admin/properties/{$property->id}", [
                'title' => 'Updated Property',
                'description' => 'Updated Description',
                'location' => 'Updated Location',
                'type' => 'apartment',
                'listing_type' => 'purchase',
                'status' => 'available',
                'booking_price' => 100000,
                'rental_price' => 200000,
                'purchase_price' => 300000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 100,
                'parking' => 1,
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Updated Property',
            'description' => 'Updated Description',
            'location' => 'Updated Location'
        ]);
    }

    public function test_admin_can_delete_property(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create();

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->delete("/admin/properties/{$property->id}", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_property_status_updates_when_order_completed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available']);
        $order = Order::factory()->create([
            'property_id' => $property->id,
            'user_id' => $user->id,
            'order_type' => 'purchase',
            'status' => 'paid',
            'customer_signed' => true
        ]);

        $response = $this
            ->actingAs($admin)
            ->withSession(['_token' => $this->getCsrfToken()])
            ->post("/admin/orders/{$order->id}/sign", [
                '_token' => $this->getCsrfToken()
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'status' => 'sold'
        ]);
    }

    public function test_can_create_property()
    {
        $propertyData = [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'location' => $this->faker->address,
            'type' => 'house',
            'listing_type' => 'purchase',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 150,
            'parking' => 2,
            'purchase_price' => 250000,
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/properties', $propertyData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'title',
                'description',
                'location',
                'type',
                'listing_type',
                'bedrooms',
                'bathrooms',
                'area',
                'parking',
                'purchase_price',
                'created_at',
                'updated_at',
            ]);

        $this->assertDatabaseHas('properties', [
            'title' => $propertyData['title'],
            'type' => $propertyData['type'],
            'listing_type' => $propertyData['listing_type'],
        ]);
    }

    public function test_cannot_create_property_without_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/properties', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'description',
                'location',
                'type',
                'listing_type',
                'bedrooms',
                'bathrooms',
                'area',
                'parking',
            ]);
    }

    public function test_can_update_property()
    {
        $property = Property::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'location' => 'Updated Location',
            'type' => 'apartment',
            'listing_type' => 'rental',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 100,
            'parking' => 1,
            'rental_price' => 1500,
        ];

        $response = $this->actingAs($this->user)
            ->putJson("/api/properties/{$property->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'title' => $updateData['title'],
                'description' => $updateData['description'],
                'location' => $updateData['location'],
                'type' => $updateData['type'],
                'listing_type' => $updateData['listing_type'],
            ]);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => $updateData['title'],
            'type' => $updateData['type'],
            'listing_type' => $updateData['listing_type'],
        ]);
    }

    public function test_can_delete_property()
    {
        $property = Property::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/properties/{$property->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Property deleted successfully.']);

        $this->assertDatabaseMissing('properties', [
            'id' => $property->id,
        ]);
    }

    public function test_cannot_delete_other_users_property()
    {
        $otherUser = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/properties/{$property->id}");

        $response->assertStatus(403);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
        ]);
    }

    public function test_can_list_properties()
    {
        Property::factory()->count(3)->create();

        $response = $this->getJson('/api/properties');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'location',
                        'type',
                        'listing_type',
                        'bedrooms',
                        'bathrooms',
                        'area',
                        'parking',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_filter_properties()
    {
        Property::factory()->create(['type' => 'house']);
        Property::factory()->create(['type' => 'apartment']);
        Property::factory()->create(['type' => 'villa']);

        $response = $this->getJson('/api/properties?type=house');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    ['type' => 'house']
                ]
            ]);
    }
} 