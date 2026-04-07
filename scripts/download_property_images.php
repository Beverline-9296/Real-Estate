<?php

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\Storage;

$images = [
    // Villa images
    ['url' => 'https://images.unsplash.com/photo-1613977257363-707ba9348227', 'name' => 'villa1.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4', 'name' => 'villa1-2.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1613977257365-aaae5a9817ff', 'name' => 'villa1-3.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9', 'name' => 'villa1-4.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c', 'name' => 'villa1-5.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1600607687644-aac4c3eac7f4', 'name' => 'villa1-6.jpg'],
    
    // Apartment images
    ['url' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267', 'name' => 'apartment1.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688', 'name' => 'apartment1-2.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858', 'name' => 'apartment1-3.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb', 'name' => 'apartment1-4.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1502005097973-6a7082348e28', 'name' => 'apartment1-5.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1484101403633-562f891dc89a', 'name' => 'apartment1-6.jpg'],
    
    // Condo images
    ['url' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2', 'name' => 'condo1.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d', 'name' => 'condo1-2.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1560185127-6ed189bf02f4', 'name' => 'condo1-3.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1560184897-ae75f418493e', 'name' => 'condo1-4.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1560448204-603b3fc33ddc', 'name' => 'condo1-5.jpg'],
    ['url' => 'https://images.unsplash.com/photo-1560449752-09cffa2321cf', 'name' => 'condo1-6.jpg']
];

// Download images directly to storage/app/public/properties
$targetDir = __DIR__ . '/../storage/app/public/properties';

// Create directory if it doesn't exist
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Download images
foreach ($images as $image) {
    $targetPath = $targetDir . '/' . $image['name'];
    
    if (!file_exists($targetPath)) {
        echo "Downloading {$image['name']}...\n";
        $imageContent = file_get_contents($image['url'] . '?w=1200&q=80');
        if ($imageContent !== false) {
            file_put_contents($targetPath, $imageContent);
            echo "Successfully downloaded {$image['name']}\n";
        } else {
            echo "Failed to download {$image['name']}\n";
        }
    } else {
        echo "Skipping {$image['name']} (already exists)\n";
    }
}

echo "Done!\n";
