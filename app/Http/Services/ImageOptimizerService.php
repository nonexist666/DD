<?php
// app/Services/ImageOptimizerService.php
namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class ImageOptimizerService
{
    public function uploadAndOptimize($file, $folder = 'uploads')
    {
        $manager = new ImageManager(new Driver());
        
        // Baca file gambar
        $image = $manager->read($file);

        // Resize proporsional max lebar 1200px dan kompres quality 80%
        $image->scale(width: 1200);
        $encoded = $image->toJpeg(quality: 80);

        // Buat nama file unik
        $filename = $folder . '/' . uniqid() . '.jpg';

        // Simpan ke disk public
        Storage::disk('public')->put($filename, $encoded);

        return $filename;
    }
}