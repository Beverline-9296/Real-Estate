<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use App\Models\PropertyImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            // Get admin user ID
            $adminId = User::where('is_admin', true)->first()->id;

            // Sample properties with their images
            $properties = [
                [
                    'title' => 'Luxury Villa with Pool',
                    'description' => 'A beautiful luxury villa with private pool and stunning views. Features include high ceilings, modern appliances, and smart home technology. This magnificent property offers the perfect blend of luxury and comfort. The villa features a spacious open floor plan, gourmet kitchen, and floor-to-ceiling windows that flood the space with natural light. Enjoy the outdoor living space with a custom infinity pool, outdoor kitchen, and breathtaking mountain views.',
                    'booking_price' => 1.5,
                    'rental_price' => 10.0,
                    'purchase_price' => 150.0,
                    'location' => 'Malibu, California',
                    'type' => 'villa',
                    'listing_type' => 'booking',
                    'status' => 'available',
                    'bedrooms' => 5,
                    'bathrooms' => 4,
                    'area' => 3500,
                    'parking' => 2,
                    'user_id' => $adminId,
                    'images' => [
                        ['path' => 'properties/villa1.jpg', 'is_primary' => true],
                        ['path' => 'properties/villa1-2.jpg', 'is_primary' => false],
                        ['path' => 'properties/villa1-3.jpg', 'is_primary' => false],
                        ['path' => 'properties/villa1-4.jpg', 'is_primary' => false],
                        ['path' => 'properties/villa1-5.jpg', 'is_primary' => false]
                    ]
                ],
                [
                    'title' => 'Modern City Apartment',
                    'description' => 'A stylish and modern apartment in the heart of the city. Recently renovated with premium finishes and stunning city views. This urban oasis features hardwood floors throughout, a state-of-the-art kitchen with stainless steel appliances, and a private balcony offering breathtaking views of the city skyline. The master suite includes a spa-like bathroom and custom closets. Building amenities include 24/7 doorman, fitness center, and rooftop terrace.',
                    'booking_price' => 0.5,
                    'rental_price' => 3.0,
                    'purchase_price' => 40.0,
                    'location' => 'Downtown Manhattan, NY',
                    'type' => 'apartment',
                    'listing_type' => 'rental',
                    'status' => 'available',
                    'bedrooms' => 2,
                    'bathrooms' => 1,
                    'area' => 1200,
                    'parking' => 1,
                    'user_id' => $adminId,
                    'images' => [
                        ['path' => 'properties/apartment1.jpg', 'is_primary' => true],
                        ['path' => 'properties/apartment1-2.jpg', 'is_primary' => false],
                        ['path' => 'properties/apartment1-3.jpg', 'is_primary' => false],
                        ['path' => 'properties/apartment1-4.jpg', 'is_primary' => false],
                        ['path' => 'properties/apartment1-5.jpg', 'is_primary' => false],
                        ['path' => 'properties/apartment1-6.jpg', 'is_primary' => false]
                    ]
                ],
                [
                    'title' => 'Beachfront Condo',
                    'description' => 'Luxurious beachfront condo with panoramic ocean views. Direct beach access and resort-style amenities. Wake up to the sound of waves in this stunning oceanfront property. The unit features an open concept living area, designer kitchen, and a spacious master suite. Resort amenities include an infinity pool overlooking the ocean, state-of-the-art fitness center, spa, 24-hour security, and concierge service. The gourmet kitchen boasts custom cabinetry, quartz countertops, and high-end appliances.',
                    'booking_price' => 0.8,
                    'rental_price' => 5.0,
                    'purchase_price' => 80.0,
                    'location' => 'Miami Beach, FL',
                    'type' => 'condo',
                    'listing_type' => 'purchase',
                    'status' => 'available',
                    'bedrooms' => 3,
                    'bathrooms' => 2,
                    'area' => 1800,
                    'parking' => 1,
                    'user_id' => $adminId,
                    'images' => [
                        ['path' => 'properties/condo1.jpg', 'is_primary' => true],
                        ['path' => 'properties/condo1-2.jpg', 'is_primary' => false],
                        ['path' => 'properties/condo1-3.jpg', 'is_primary' => false],
                        ['path' => 'properties/condo1-4.jpg', 'is_primary' => false],
                        ['path' => 'properties/condo1-5.jpg', 'is_primary' => false]
                    ]
                ]
            ];

            foreach ($properties as $propertyData) {
                $images = $propertyData['images'];
                unset($propertyData['images']);
                
                // Create property
                $property = Property::create($propertyData);

                // Handle images
                foreach ($images as $imageData) {
                    $sourcePath = database_path('seeders/images/' . basename($imageData['path']));
                    if (File::exists($sourcePath)) {
                        // Create storage directory if it doesn't exist
                        $storageDir = storage_path('app/public/properties');
                        if (!File::exists($storageDir)) {
                            File::makeDirectory($storageDir, 0755, true);
                        }

                        // Copy image to storage
                        $destinationPath = 'public/' . $imageData['path'];
                        if (!Storage::exists($destinationPath)) {
                            Storage::put($destinationPath, File::get($sourcePath));
                        }

                        // Create image record
                        $property->images()->create([
                            'image_path' => $imageData['path'],
                            'is_primary' => $imageData['is_primary']
                        ]);
                    }
                }
            }

            DB::commit();
            $this->command->info('Properties seeded successfully with images!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed properties: ' . $e->getMessage());
            throw $e;
        }
    }
}
