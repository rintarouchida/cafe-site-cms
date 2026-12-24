<?php

namespace Database\Factories;

use App\Models\SpecialClosure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpecialClosure>
 */
class SpecialClosureFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => fake()->unique()->dateTimeBetween('+1 day', '+1 year')->format('Y-m-d'),
            'reason' => null,
        ];
    }
}
