<?php

use App\Enums\PostStatus;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->input = ['title' => '冬のお知らせ', 'slug' => 'winter', 'body' => '<p>本文です</p>', 'visibility' => 'draft', 'thumbnail_id' => null];
});

test('追加、編集、削除できる', function () {
    $media = Media::factory()->create();
    $this->get('/admin/posts/create')->assertInertia(fn (Assert $page) => $page->component('admin/posts/Form')->where('post', null));
    $this->post('/admin/posts', [...$this->input, 'thumbnail_id' => $media->id])->assertSessionHasNoErrors()->assertRedirect('/admin/posts');

    $post = Post::sole();
    expect($post->user_id)->toBe($this->user->id)->and($post->published_at)->toBeNull();
    $this->get("/admin/posts/{$post->id}/edit")->assertInertia(
        fn (Assert $page) => $page->where('post.slug', 'winter')->where('thumbnail.id', $media->id)->where('wasPublished', false),
    );
    $this->get('/admin/posts')->assertInertia(fn (Assert $page) => $page->where('posts.data.0.visibility', 'draft'));
    $this->delete("/admin/media/{$media->id}")->assertInertiaFlash('toast.message', '使用中のため削除できません:お知らせ「冬のお知らせ」');

    // 自分のURLのままでも保存できる
    $this->put("/admin/posts/{$post->id}", [...$this->input, 'title' => '変更後'])->assertSessionHasNoErrors();
    expect($post->refresh()->title)->toBe('変更後')->and($post->thumbnail_id)->toBeNull();

    $this->delete("/admin/posts/{$post->id}");
    $this->assertModelMissing($post);
});

test('最初に公開した日時を記録し、再公開しても変えない', function () {
    $this->travelTo($first = CarbonImmutable::parse('2026-12-01 10:00'));
    $this->post('/admin/posts', [...$this->input, 'visibility' => 'published']);
    $post = Post::sole();
    expect($post->published_at->equalTo($first))->toBeTrue();

    $this->travelTo('2026-12-10 10:00');
    $this->put("/admin/posts/{$post->id}", $this->input);
    expect($post->refresh()->status)->toBe(PostStatus::Draft);

    $this->put("/admin/posts/{$post->id}", [...$this->input, 'visibility' => 'published']);
    expect($post->refresh()->published_at->equalTo($first))->toBeTrue();
});

test('URLが空なら自動で付け、編集時は今のURLを保つ', function () {
    $this->travelTo('2026-12-24 10:00');
    $this->post('/admin/posts', [...$this->input, 'slug' => '']);
    $post = Post::sole();
    expect($slug = $post->slug)->toMatch('/\A20261224-[a-z0-9]{8}\z/');

    $this->put("/admin/posts/{$post->id}", [...$this->input, 'slug' => '']);
    expect($post->refresh()->slug)->toBe($slug);
});

test('正しくない入力は保存しない', function (string $field, mixed $value) {
    Post::factory()->create(['slug' => 'used']);

    $this->post('/admin/posts', [...$this->input, $field => $value])->assertSessionHasErrors($field);
    $this->assertDatabaseCount('posts', 1);
})->with([
    ['title', ''],
    ['slug', '日本語'],
    ['slug', 'a/b'],
    ['slug', '-a'],
    ['slug', 'used'],
    ['body', ''],
    ['body', '<p></p>'],
    ['body', '<script>alert(1)</script>'],
    ['body', ['配列']],
    ['body', '<p>'.str_repeat('あ', 21843).'</p>'],
    ['visibility', 'unknown'],
    ['thumbnail_id', 999999],
]);

test('長い本文を途中で切らずに保存する', function () {
    $body = '<p>'.str_repeat('あ', 21000).'</p>';

    $this->post('/admin/posts', [...$this->input, 'body' => $body])->assertSessionHasNoErrors();
    expect(Post::sole()->body)->toBe($body);
});

test('本文から危険なHTMLを取り除く', function (string $html, string $removed) {
    $this->post('/admin/posts', [...$this->input, 'visibility' => 'published', 'body' => "<p>残る文</p>{$html}"])->assertSessionHasNoErrors();

    expect(Post::sole()->body)->toContain('<p>残る文</p>')->not->toContain($removed);
    $this->get('/news/winter')->assertOk()->assertDontSee($removed, false);
})->with([
    ['<script>alert(1)</script>', 'alert(1)'],
    ['<img src="x" onerror="alert(1)">', 'onerror'],
    ['<p onclick="alert(1)">a</p>', 'onclick'],
    ['<a href="javascript:alert(1)">a</a>', 'javascript:'],
    ['<a href="JaVaScRiPt:alert(1)">a</a>', 'alert(1)'],
    ["<a href=\"java\tscript:alert(1)\">a</a>", 'alert(1)'],
    ['<a href="data:text/html,x">a</a>', 'data:'],
    ['<iframe src="https://example.com"></iframe>', 'iframe'],
    ['<svg onload="alert(1)"></svg>', 'svg'],
    ['<p style="position:fixed">a</p>', 'style='],
]);

test('要件で決めた装飾とリンクは残す', function () {
    $body = '<h2>見出し</h2><h3>小見出し</h3><p><strong>太字</strong><br />改行</p><ul><li><p>点</p></li></ul><ol><li><p>番号</p></li></ol><blockquote><p>引用</p></blockquote>';
    $links = ['https://example.com/a', 'http://example.com/', 'mailto:shop@example.com', 'tel:0000000000'];
    $html = $body.implode('', array_map(fn (string $url) => "<p><a href=\"{$url}\">先</a></p>", $links));

    $this->post('/admin/posts', [...$this->input, 'body' => $html])->assertSessionHasNoErrors();

    $saved = html_entity_decode(Post::sole()->body);
    expect($saved)->toContain($body)->toContain('rel="noopener noreferrer"');
    foreach ($links as $url) {
        expect($saved)->toContain("href=\"{$url}\"");
    }
});

test('書いた人を削除しても、お知らせは残る', function () {
    $this->post('/admin/posts', $this->input);
    $this->user->delete();

    expect(Post::sole()->user_id)->toBeNull();
});

/** 予約の入力 */
function schedule(string $at): array
{
    return [...test()->input, 'visibility' => 'scheduled', 'scheduled_at' => $at];
}

test('予約すると、一覧に「予約中」と公開予定の日時が出る', function () {
    $this->travelTo('2026-12-24 10:00');
    $this->post('/admin/posts', schedule('2026-12-25T09:30'))->assertSessionHasNoErrors();

    $post = Post::sole();
    expect($post->published_at->format('Y-m-d H:i:s'))->toBe('2026-12-25 09:30:00');
    foreach (['/admin/posts' => 'posts.data.0', '/admin' => 'posts.0'] as $url => $key) {
        $this->get($url)->assertInertia(fn (Assert $page) => $page
            ->where("{$key}.visibility", 'scheduled')->where("{$key}.published_at", '2026年12月25日 09:30'));
    }
    $this->get("/admin/posts/{$post->id}/edit")->assertInertia(fn (Assert $page) => $page
        ->where('post.visibility', 'scheduled')->where('post.scheduled_at', '2026-12-25T09:30')->where('wasPublished', false));
});

test('予約の日時は必須で、現在より後だけを指定できる', function (string $at, bool $valid) {
    $this->travelTo('2026-12-24 10:00:30');

    $response = $this->post('/admin/posts', schedule($at));

    $valid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('scheduled_at');
    $this->assertDatabaseCount('posts', $valid ? 1 : 0);
})->with([
    ['', false], ['明日', false], ['2026-12-25', false], ['2026-12-23T10:00', false], ['2026-12-24T10:00', false],
    ['2026-12-24T10:01', true],
]);

test('予約を「今すぐ公開」に変えると、すぐに公開される', function () {
    $this->travelTo($now = CarbonImmutable::parse('2026-12-24 10:00'));
    $post = Post::factory()->scheduled()->create(['slug' => 'winter']);

    $this->put("/admin/posts/{$post->id}", [...$this->input, 'visibility' => 'published'])->assertSessionHasNoErrors();

    expect($post->refresh()->published_at->equalTo($now))->toBeTrue();
    $this->get('/news/winter')->assertOk();
});

test('予約の日時を変えられ、下書きに戻すと日時が消える', function () {
    $this->travelTo('2026-12-24 10:00');
    $post = Post::factory()->scheduled()->create(['slug' => 'winter']);

    $this->put("/admin/posts/{$post->id}", schedule('2027-01-05T08:00'))->assertSessionHasNoErrors();
    expect($post->refresh()->published_at->format('Y-m-d H:i'))->toBe('2027-01-05 08:00');

    $this->put("/admin/posts/{$post->id}", $this->input)->assertSessionHasNoErrors();
    expect($post->refresh()->published_at)->toBeNull();

    // 前の予約の日時に影響されず、公開した日時が付く
    $this->travelTo('2026-12-26 10:00');
    $this->put("/admin/posts/{$post->id}", [...$this->input, 'visibility' => 'published']);
    expect($post->refresh()->published_at->format('Y-m-d H:i'))->toBe('2026-12-26 10:00');
});

test('一度公開したお知らせは、下書きに戻しても予約にできない', function (PostStatus $status) {
    $post = Post::factory()->published()->create(['slug' => 'winter', 'status' => $status]);
    $publishedAt = $post->fresh()->published_at;

    $this->put("/admin/posts/{$post->id}", schedule(now()->addDay()->format('Y-m-d\TH:i')))->assertSessionHasErrors('visibility');

    expect($post->refresh()->published_at->equalTo($publishedAt))->toBeTrue()->and($post->status)->toBe($status);
})->with([PostStatus::Published, PostStatus::Draft]);

test('編集中に予約の時刻が来ても、そのまま保存でき、公開日時は変わらない', function () {
    $this->travelTo('2026-12-24 10:00');
    $this->post('/admin/posts', schedule('2026-12-24T10:05'));
    $post = Post::sole();

    $this->travelTo('2026-12-24 10:06');
    $this->put("/admin/posts/{$post->id}", [...schedule('2026-12-24T10:05'), 'title' => '直した題'])->assertSessionHasNoErrors();

    expect($post->refresh()->title)->toBe('直した題')->and($post->published_at->format('H:i:s'))->toBe('10:05:00');
    $this->get('/news/winter')->assertOk();
});
