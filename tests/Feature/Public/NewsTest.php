<?php

use App\Models\Media;
use App\Models\Post;
use Database\Seeders\ShopSeeder;

beforeEach(fn () => $this->seed(ShopSeeder::class));

test('下書きと未来の日時のお知らせは、一覧にも詳細URLにもトップにも出ない', function () {
    Post::factory()->create(['title' => '下書きの記事', 'slug' => 'draft-post']);
    Post::factory()->published('+1 hour')->create(['title' => '未来の記事', 'slug' => 'future-post']);

    foreach (['/', '/news'] as $path) {
        $this->get($path)->assertOk()->assertDontSee('下書きの記事')->assertDontSee('未来の記事');
    }
    $this->get('/news/draft-post')->assertNotFound();
    $this->get('/news/future-post')->assertNotFound();
    $this->get('/news/unknown')->assertNotFound();
});

test('公開後に下書きへ戻すと、公開サイトから消える', function () {
    $post = Post::factory()->published()->create(['slug' => 'back']);
    $this->get('/news/back')->assertOk();

    $post->update(['status' => 'draft']);
    $this->get('/news/back')->assertNotFound();
});

test('新しい順に10件ずつ表示する', function () {
    foreach (range(1, 11) as $day) {
        Post::factory()->published("-{$day} days")->create(['title' => sprintf('記事%02d', $day)]);
    }

    $this->get('/news')->assertSeeInOrder(['記事01', '記事02', '記事10'])->assertDontSee('記事11');
    $this->get('/news?page=2')->assertSee('記事11')->assertDontSee('記事10');
});

test('詳細に本文、画像、説明を出す', function () {
    Post::factory()->published()->create([
        'title' => '新しい豆', 'slug' => 'beans', 'body' => '<h2>産地</h2><p>A &amp; B</p>',
        'thumbnail_id' => Media::factory()->create(['alt' => '豆の写真'])->id,
    ]);

    $this->get('/news/beans')->assertOk()
        ->assertSee('<title>新しい豆 | サンプル珈琲店</title>', false)
        ->assertSee('content="産地 A &amp; B"', false)
        ->assertSee('<h2>産地</h2>', false)
        ->assertSee('豆の写真');
});

test('予約中のお知らせは、公開日時まで一覧、トップ、詳細URLのどこにも出ず、時刻が来ると出る', function () {
    $this->travelTo('2026-12-24 10:00');
    $post = Post::factory()->scheduled('+1 hour')->create(['title' => '予約した記事']);

    $this->travelTo('2026-12-24 10:59:59');
    $this->get('/news')->assertOk()->assertDontSee('予約した記事');
    $this->get('/')->assertOk()->assertDontSee('予約した記事');
    $this->get("/news/{$post->slug}")->assertNotFound();

    $this->travelTo('2026-12-24 11:00:00');
    $this->get('/news')->assertSee('予約した記事');
    $this->get('/')->assertSee('予約した記事');
    $this->get("/news/{$post->slug}")->assertOk();
});
