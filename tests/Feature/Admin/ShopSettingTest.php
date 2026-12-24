<?php

use App\Models\ShopSetting;
use App\Models\User;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->actingAs(User::factory()->admin()->create());
    $this->input = [
        'name' => '見本喫茶',
        'introduction' => null,
        'address' => '見本県見本市1-1',
        'phone' => '000-0000-0000',
        'notification_email' => 'new@example.com',
    ];
});

test('管理者は基本情報を編集できる', function () {
    $this->get('/admin/shop')->assertOk()->assertInertia(
        fn (Assert $page) => $page->component('admin/shop/Edit')->where('shop.name', 'サンプル珈琲店')->has('hours', 7),
    );

    $this->put('/admin/shop', $this->input)->assertSessionHasNoErrors()->assertRedirect('/admin/shop');

    expect(ShopSetting::count())->toBe(1)
        ->and(ShopSetting::current()->only(array_keys($this->input)))->toBe($this->input);
    $this->get('/')->assertSee('見本喫茶');
});

test('正しくない基本情報は保存しない', function (string $field, mixed $value) {
    $this->put('/admin/shop', [...$this->input, $field => $value])->assertSessionHasErrors($field);

    expect(ShopSetting::current()->name)->toBe('サンプル珈琲店');
})->with([
    ['name', ''],
    ['name', str_repeat('あ', 101)],
    ['address', ''],
    ['phone', '電話なし'],
    ['notification_email', 'not-an-email'],
]);
