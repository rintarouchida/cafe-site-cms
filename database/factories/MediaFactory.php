<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'path' => 'media/'.fake()->uuid().'.webp',
            'thumb_path' => 'media/'.fake()->uuid().'-480.webp',
            'alt' => null,
            'width' => 1600,
            'height' => 1067,
        ];
    }
}
