<?php

use App\Enums\ContactStatus;
use App\Models\Contact;
use App\Models\Post;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('未対応の件数と、最新の問い合わせとお知らせを5件ずつ表示する', function () {
    $contacts = collect(range(1, 6))->map(fn (int $day) => Contact::factory()->create(['created_at' => now()->subDays($day)]));
    Contact::factory()->create(['status' => ContactStatus::Done, 'created_at' => now()->subYear()]);
    $posts = Post::factory()->count(6)->create();

    $this->actingAs(User::factory()->create())->get('/admin')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/Dashboard')
        ->where('newContactCount', 6)
        ->where('contacts', fn ($items) => $items->pluck('id')->all() === $contacts->take(5)->pluck('id')->all())
        ->where('posts', fn ($items) => $items->pluck('id')->all() === $posts->reverse()->take(5)->pluck('id')->values()->all())
        ->missing('contacts.0.email')
        ->missing('contacts.0.body'));
});

test('何も登録されていなくても開ける', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('newContactCount', 0)->has('contacts', 0)->has('posts', 0));
});
