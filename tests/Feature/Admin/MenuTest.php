<?php

use App\Models\Media;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\User;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->actingAs(User::factory()->create());
});

test('カテゴリを追加、編集、削除できる', function () {
    $this->post('/admin/menu/categories', ['name' => '珈琲', 'sort_order' => 1])->assertRedirect('/admin/menu');
    $category = MenuCategory::sole();

    $this->put("/admin/menu/categories/{$category->id}", ['name' => 'コーヒー', 'sort_order' => 2])->assertSessionHasNoErrors();
    expect($category->refresh()->only(['name', 'sort_order']))->toBe(['name' => 'コーヒー', 'sort_order' => 2]);

    $this->delete("/admin/menu/categories/{$category->id}");
    $this->assertModelMissing($category);
});

test('商品が残っているカテゴリは削除できず、理由を伝える', function () {
    $item = MenuItem::factory()->create();

    $this->delete("/admin/menu/categories/{$item->menu_category_id}")->assertInertiaFlash('toast.type', 'error');

    $this->assertDatabaseCount('menu_categories', 1);
});

test('商品を追加、編集、削除でき、品切れが公開サイトに出る', function () {
    $input = [
        'menu_category_id' => MenuCategory::factory()->create()->id,
        'name' => 'カフェラテ',
        'price' => 1550,
        'description' => null,
        'image_id' => Media::factory()->create()->id,
        'is_sold_out' => false,
        'sort_order' => 0,
    ];

    $this->get('/admin/menu/items/create')->assertInertia(fn (Assert $page) => $page->component('admin/menu/ItemForm')->where('item', null));
    $this->post('/admin/menu/items', $input)->assertSessionHasNoErrors()->assertRedirect('/admin/menu');
    $item = MenuItem::sole();
    $this->get('/menu')->assertSee('カフェラテ')->assertSee('1,550円')->assertSee('税込')->assertDontSee('品切れ');

    $this->get("/admin/menu/items/{$item->id}/edit")->assertInertia(
        fn (Assert $page) => $page->where('item.price', 1550)->where('image.id', $input['image_id']),
    );
    $this->put("/admin/menu/items/{$item->id}", [...$input, 'is_sold_out' => true, 'image_id' => null])->assertSessionHasNoErrors();
    expect($item->refresh()->image_id)->toBeNull();
    $this->get('/menu')->assertSee('カフェラテ')->assertSee('品切れ');
    $this->get('/admin/menu')->assertInertia(fn (Assert $page) => $page->where('categories.0.items.0.is_sold_out', true));

    $this->delete("/admin/menu/items/{$item->id}");
    $this->assertModelMissing($item);
});

test('正しくない商品は保存しない', function (string $field, mixed $value) {
    $this->post('/admin/menu/items', [
        'menu_category_id' => MenuCategory::factory()->create()->id,
        'name' => '紅茶', 'price' => 500, 'is_sold_out' => false, 'sort_order' => 0,
        $field => $value,
    ])->assertSessionHasErrors($field);

    $this->assertDatabaseEmpty('menu_items');
})->with([
    ['menu_category_id', 999999],
    ['name', ''],
    ['price', -1],
    ['price', '1.5'],
    ['image_id', 999999],
]);
