<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'slug' => fake()->unique()->slug(3),
            'body' => '<p>本文</p>',
            'status' => PostStatus::Draft,
        ];
    }

    public function scheduled(string $at = '+1 day'): static
    {
        return $this->published($at);
    }

    public function published(string $at = '-1 day'): static
    {
        return $this->state(['status' => PostStatus::Published, 'published_at' => now()->modify($at)]);
    }
}
