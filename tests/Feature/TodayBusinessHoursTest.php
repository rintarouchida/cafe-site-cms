<?php

use App\Models\SpecialClosure;
use Carbon\CarbonImmutable;
use Database\Seeders\ShopSeeder;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    // 2026-12-24は木曜日
    $this->travelTo(CarbonImmutable::parse('2026-12-24 12:00', 'Asia/Tokyo'));
});

test('曜日の営業時間を表示する', function () {
    $this->get('/')->assertOk()->assertSee('サンプル珈琲店')->assertSee('10:00〜19:00');
});

test('休みの曜日は定休日と表示する', function () {
    $this->travelTo(CarbonImmutable::parse('2026-12-23 12:00', 'Asia/Tokyo'));

    $this->get('/')->assertSee('定休日');
});

test('臨時休業日を、曜日の営業時間より優先する', function () {
    SpecialClosure::factory()->create(['date' => '2026-12-24', 'reason' => '内部向けの理由']);

    $this->get('/')->assertSee('臨時休業')->assertDontSee('10:00')->assertDontSee('内部向けの理由');
});

test('日付の切り替わりを日本時間で判定する', function () {
    SpecialClosure::factory()->create(['date' => '2026-12-25']);

    $this->travelTo(CarbonImmutable::parse('2026-12-24 23:59', 'Asia/Tokyo'));
    $this->get('/')->assertDontSee('臨時休業');

    $this->travelTo(CarbonImmutable::parse('2026-12-25 00:01', 'Asia/Tokyo'));
    $this->get('/')->assertSee('臨時休業');
});

test('公開サイトで通知先メールとVueを出さず、セキュリティヘッダーを付ける', function () {
    $this->get('/')
        ->assertDontSee('shop@example.com')
        ->assertDontSee('app.ts')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});
