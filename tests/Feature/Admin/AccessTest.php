<?php

use App\Models\SpecialClosure;
use App\Models\User;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(ShopSeeder::class));

dataset('管理者専用の操作', [
    '店舗情報の画面' => ['get', '/admin/shop'],
    '基本情報の更新' => ['put', '/admin/shop'],
    '営業時間の更新' => ['put', '/admin/shop/hours'],
    '臨時休業の追加' => ['post', '/admin/shop/closures'],
    '臨時休業の削除' => ['delete', '/admin/shop/closures/{id}'],
]);

test('未ログインでは管理画面に入れない', function (string $method, string $path) {
    $path = str_replace('{id}', (string) SpecialClosure::factory()->create()->id, $path);

    $this->{$method}($path)->assertRedirect('/login');
    $this->assertDatabaseCount('special_closures', 1);
})->with('管理者専用の操作');

test('未ログインでダッシュボードを開くとログイン画面へ移る', function () {
    $this->get('/admin')->assertRedirect('/login');
});

test('スタッフが管理者専用の操作をすると403になる', function (string $method, string $path) {
    $path = str_replace('{id}', (string) SpecialClosure::factory()->create()->id, $path);

    $this->actingAs(User::factory()->create())->{$method}($path)->assertForbidden();
    $this->assertDatabaseCount('special_closures', 1);
})->with('管理者専用の操作');

test('メニューの表示が権限に合う', function (bool $isAdmin) {
    $user = $isAdmin ? User::factory()->admin()->create() : User::factory()->create();

    $this->actingAs($user)->get('/admin')->assertOk()->assertInertia(
        fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->where('auth.can.manageShop', $isAdmin)
            ->missing('auth.user.password'),
    );
})->with(['管理者' => true, 'スタッフ' => false]);

test('スタッフも管理者も、問い合わせ、お知らせ、メニュー、ギャラリー、画像の画面を開ける', function (string $path) {
    $this->get($path)->assertRedirect('/login');

    foreach ([User::factory()->create(), User::factory()->admin()->create()] as $user) {
        $this->actingAs($user)->get($path)->assertOk();
    }
})->with(['/admin/contacts', '/admin/posts', '/admin/menu', '/admin/gallery', '/admin/media']);

test('未ログインでは画像を登録できない', function () {
    $this->post('/admin/media')->assertRedirect('/login');
    $this->getJson('/admin/media/picker')->assertUnauthorized();
});
