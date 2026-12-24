<?php

namespace Database\Factories;

use App\Enums\ContactStatus;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => null,
            'body' => '席の予約はできますか。',
            'status' => ContactStatus::New,
            'submission_token' => fake()->uuid(),
            'privacy_agreed_at' => now(),
            'notified_at' => now(),
            'auto_replied_at' => now(),
        ];
    }
}
