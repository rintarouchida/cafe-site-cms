<?php

use Database\Seeders\ShopSeeder;

test('プライバシーポリシーを、フッターと問い合わせ画面から開ける', function () {
    $this->seed(ShopSeeder::class);

    $this->get('/privacy')->assertOk()->assertSee('サンプル珈琲店')->assertSee('対応が完了した日から1年');
    $this->get('/')->assertSee('href="'.route('privacy').'"', false);
    $this->get('/contact')->assertSee('href="'.route('privacy').'"', false);
});
