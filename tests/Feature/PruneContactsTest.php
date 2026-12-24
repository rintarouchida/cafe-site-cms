<?php

use App\Enums\ContactStatus;
use App\Models\Contact;
use App\Models\ContactReply;

test('完了から1年を過ぎた問い合わせだけを削除する', function () {
    $this->travelTo('2026-12-24 03:00:00');
    $completedAt = function (string $date): Contact {
        $contact = Contact::factory()->create(['status' => ContactStatus::Done, 'created_at' => '2024-01-01']);
        $contact->forceFill(['completed_at' => $date])->save();

        return $contact;
    };

    $expired = $completedAt('2025-12-24 02:59:59');
    $justOneYear = $completedAt('2025-12-24 03:00:00');
    $new = Contact::factory()->create(['created_at' => '2024-01-01']);
    $reopened = $completedAt('2025-01-01 00:00:00');
    $reopened->update(['status' => ContactStatus::InProgress]);

    $expiredReply = ContactReply::factory()->for($expired)->create();
    $keptReply = ContactReply::factory()->for($reopened)->create();

    $this->artisan('contacts:prune')->expectsOutput('1件の問い合わせを削除しました。')->assertSuccessful();

    $this->assertModelMissing($expired);
    $this->assertModelMissing($expiredReply);
    $this->assertModelExists($keptReply);
    $this->assertModelExists($justOneYear);
    $this->assertModelExists($new);
    $this->assertModelExists($reopened);

    $this->travel(1)->seconds();
    $this->artisan('contacts:prune')->assertSuccessful();
    $this->assertModelMissing($justOneYear);
});
