<?php

use App\Models\SpecialClosure;
use App\Models\User;
use Database\Seeders\ShopSeeder;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->actingAs(User::factory()->admin()->create());
});

test('臨時休業日を追加、削除できる', function () {
    $this->post('/admin/shop/closures', ['date' => today()->toDateString(), 'reason' => '設備点検'])
        ->assertSessionHasNoErrors()->assertRedirect('/admin/shop');

    $closure = SpecialClosure::sole();
    expect($closure->date->isToday())->toBeTrue()->and($closure->reason)->toBe('設備点検');

    $this->delete("/admin/shop/closures/{$closure->id}")->assertRedirect('/admin/shop');
    $this->assertDatabaseEmpty('special_closures');
});

test('過去の日付と、登録済みの日付は追加できない', function () {
    SpecialClosure::factory()->create(['date' => today()->addDay()->toDateString()]);

    foreach ([today()->subDay(), today()->addDay()] as $date) {
        $this->post('/admin/shop/closures', ['date' => $date->toDateString()])->assertSessionHasErrors('date');
    }

    $this->assertDatabaseCount('special_closures', 1);
});
