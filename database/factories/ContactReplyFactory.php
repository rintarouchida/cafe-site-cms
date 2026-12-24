<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\ContactReply;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactReply>
 */
class ContactReplyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contact_id' => Contact::factory(),
            'author_name' => fake()->name(),
            'subject' => 'お問い合わせの件',
            'body' => 'ご予約を承りました。',
            'sent_at' => now(),
            'submission_token' => fake()->uuid(),
        ];
    }

    public function unsent(): static
    {
        return $this->state(['sent_at' => null]);
    }
}
