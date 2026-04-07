<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SetupDefaultPropertyImage extends Command
{
    protected $signature = 'setup:default-property-image';
    protected $description = 'Set up the default property image in storage';

    public function handle()
    {
        $this->info('Setting up default property image...');

        // Create the properties directory if it doesn't exist
        if (!Storage::exists('public/properties')) {
            Storage::makeDirectory('public/properties');
        }

        // Create a default image if it doesn't exist
        if (!Storage::exists('public/properties/default.jpg')) {
            // Create a simple placeholder image
            $image = imagecreatetruecolor(800, 600);
            $bgColor = imagecolorallocate($image, 200, 200, 200);
            imagefill($image, 0, 0, $bgColor);
            
            // Add text
            $textColor = imagecolorallocate($image, 100, 100, 100);
            imagestring($image, 5, 350, 280, 'No Image Available', $textColor);
            
            // Save the image
            ob_start();
            imagejpeg($image);
            $imageData = ob_get_clean();
            imagedestroy($image);
            
            Storage::put('public/properties/default.jpg', $imageData);
        }

        $this->info('Default property image setup completed!');
    }
} 