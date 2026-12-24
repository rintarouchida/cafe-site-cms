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
            // 日付の重複を防ぐため、何日後かを重ならないように選ぶ
            'date' => today()->addDays(fake()->unique()->numberBetween(1, 365))->toDateString(),
            'reason' => null,
        ];
    }
}
