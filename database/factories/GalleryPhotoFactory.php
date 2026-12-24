<?php

namespace Database\Factories;

use App\Models\GalleryPhoto;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryPhoto>
 */
class GalleryPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'media_id' => Media::factory(),
            'caption' => null,
            'is_visible' => true,
            'sort_order' => 0,
        ];
    }
}
