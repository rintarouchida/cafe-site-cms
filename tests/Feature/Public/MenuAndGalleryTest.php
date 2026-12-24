<?php

use App\Models\GalleryPhoto;
use App\Models\Media;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(fn () => $this->seed(ShopSeeder::class));

test('カテゴリと商品を表示順に並べ、空のカテゴリを出さない', function () {
    $second = MenuCategory::factory()->create(['name' => '焼き菓子', 'sort_order' => 2]);
    $first = MenuCategory::factory()->create(['name' => 'コーヒー', 'sort_order' => 1]);
    MenuCategory::factory()->create(['name' => '準備中の分類']);
    MenuItem::factory()->for($second, 'category')->create(['name' => 'スコーン']);
    MenuItem::factory()->for($first, 'category')->create(['name' => 'モカ', 'sort_order' => 2]);
    MenuItem::factory()->for($first, 'category')->create(['name' => 'ブレンド', 'sort_order' => 1]);

    $this->get('/menu')->assertOk()
        ->assertSeeInOrder(['コーヒー', 'ブレンド', 'モカ', '焼き菓子', 'スコーン'])
        ->assertDontSee('準備中の分類');
});

test('ギャラリーは表示する写真だけを表示順に出す', function () {
    GalleryPhoto::factory()->create(['caption' => '二枚目', 'sort_order' => 2]);
    GalleryPhoto::factory()->create(['caption' => '一枚目', 'sort_order' => 1]);
    GalleryPhoto::factory()->create(['caption' => '非公開の写真', 'is_visible' => false]);

    $this->get('/gallery')->assertOk()->assertSeeInOrder(['一枚目', '二枚目'])->assertDontSee('非公開の写真');
});

test('入力した文字をHTMLとして扱わない', function () {
    $media = Media::factory()->create(['alt' => '"><script>alert(1)</script>']);
    MenuItem::factory()->create(['name' => '<script>alert(2)</script>', 'image_id' => $media->id]);
    GalleryPhoto::factory()->create(['media_id' => $media->id, 'caption' => '"><script>alert(3)</script>']);

    $this->get('/menu')->assertDontSee('<script>alert', false);
    $this->get('/gallery')->assertDontSee('<script>alert', false);
});

test('何も登録されていなくても表示できる', function (string $path) {
    $this->get($path)->assertOk()->assertSee('ただいま準備中です');
})->with(['/menu', '/gallery']);

test('件数が増えても、DB問い合わせは10回以内', function (string $path) {
    MenuItem::factory()->count(8)->create(['image_id' => Media::factory()]);
    GalleryPhoto::factory()->count(8)->create();

    DB::enableQueryLog();
    $this->get($path)->assertOk();

    expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(10);
})->with(['/menu', '/gallery']);
