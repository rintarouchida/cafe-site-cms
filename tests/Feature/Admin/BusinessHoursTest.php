<?php

use App\Models\BusinessHour;
use App\Models\User;
use Database\Seeders\ShopSeeder;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->actingAs(User::factory()->admin()->create());
    $this->hours = array_map(fn (int $weekday) => [
        'weekday' => $weekday,
        'is_closed' => false,
        'open_time' => '08:30',
        'close_time' => '17:00',
    ], range(0, 6));
});

test('営業時間を保存し、休みの曜日の時刻は空にする', function () {
    $this->hours[1] = ['weekday' => 1, 'is_closed' => true, 'open_time' => '', 'close_time' => 'x'];

    $this->put('/admin/shop/hours', ['hours' => $this->hours])->assertSessionHasNoErrors()->assertRedirect('/admin/shop');

    $saved = BusinessHour::orderBy('weekday')->get();
    expect($saved)->toHaveCount(7)
        ->and($saved[0]->only(['is_closed', 'open_time', 'close_time']))->toBe(['is_closed' => false, 'open_time' => '08:30', 'close_time' => '17:00'])
        ->and($saved[1]->only(['is_closed', 'open_time', 'close_time']))->toBe(['is_closed' => true, 'open_time' => null, 'close_time' => null]);
});

test('正しくない営業時間は保存しない', function (array $change, string $errorKey) {
    $this->hours[2] = [...$this->hours[2], ...$change];

    $this->put('/admin/shop/hours', ['hours' => $this->hours])->assertSessionHasErrors($errorKey);

    expect(BusinessHour::where('weekday', 0)->first()->open_time)->toBe('09:00');
})->with([
    '営業日なのに開店時刻が空' => [['open_time' => ''], 'hours.2.open_time'],
    '営業日なのに閉店時刻が空' => [['close_time' => null], 'hours.2.close_time'],
    '閉店が開店と同じ' => [['close_time' => '08:30'], 'hours.2.close_time'],
    '閉店が開店より前' => [['close_time' => '02:00'], 'hours.2.close_time'],
    '曜日の重複' => [['weekday' => 1], 'hours.2.weekday'],
]);

test('7曜日分がそろわなければ保存しない', function () {
    $this->put('/admin/shop/hours', ['hours' => array_slice($this->hours, 0, 6)])->assertSessionHasErrors('hours');
});
