<?php

use App\Models\GalleryPhoto;
use App\Models\Media;
use App\Models\Post;
use App\Models\SpecialClosure;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(fn () => $this->seed(ShopSeeder::class));

test('トップに紹介文、最新のお知らせ3件、先頭の写真4枚を出す', function () {
    foreach (range(1, 4) as $n) {
        Post::factory()->published("-{$n} days")->create(['title' => "お知らせ{$n}番"]);
    }
    foreach (range(1, 5) as $n) {
        GalleryPhoto::factory()->create(['sort_order' => $n, 'media_id' => Media::factory()->create(['alt' => "写真{$n}番"])]);
    }
    GalleryPhoto::factory()->create(['sort_order' => 0, 'is_visible' => false, 'media_id' => Media::factory()->create(['alt' => '非表示の写真'])]);

    $this->get('/')->assertOk()
        ->assertSee('自家焙煎の珈琲')
        ->assertSeeInOrder(['写真1番', '写真4番', 'お知らせ1番', 'お知らせ3番'])
        ->assertDontSee('お知らせ4番')->assertDontSee('写真5番')->assertDontSee('非表示の写真');
});

test('お知らせも写真もなければ、その欄を出さない', function () {
    $this->get('/')->assertOk()->assertDontSee('写真をもっと見る')->assertDontSee('お知らせをすべて見る');
});

test('店舗情報に営業時間と今後の臨時休業日を出す', function () {
    $this->travelTo('2026-12-24 12:00');
    SpecialClosure::factory()->create(['date' => '2026-12-31', 'reason' => '内部向けの理由']);
    SpecialClosure::factory()->create(['date' => '2026-12-23']);

    $this->get('/shop')->assertOk()
        ->assertSee('東京都見本区架空町1-2-3')
        ->assertSeeInOrder(['日曜日', '09:00〜19:00', '水曜日', '定休日'])
        ->assertSee('2026年12月31日(木)')
        ->assertDontSee('2026年12月23日')->assertDontSee('内部向けの理由')->assertDontSee('shop@example.com');
});

test('件数が増えても、DB問い合わせは10回以内', function (string $path) {
    Post::factory()->published()->count(12)->create(['thumbnail_id' => Media::factory()]);
    Post::factory()->published()->create(['slug' => 'detail', 'thumbnail_id' => Media::factory()]);
    GalleryPhoto::factory()->count(8)->create();
    SpecialClosure::factory()->count(5)->create();

    DB::enableQueryLog();
    $this->get($path)->assertOk();

    expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(10);
})->with(['/', '/news', '/news/detail', '/shop']);
