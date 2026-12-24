<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use App\Models\Media;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Media::query()->orderBy('id')->get() as $index => $media) {
            GalleryPhoto::create([
                'media_id' => $media->id,
                'caption' => $media->alt,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
