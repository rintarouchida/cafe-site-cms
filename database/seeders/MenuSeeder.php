<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $images = Media::query()->pluck('id', 'path');

        $menu = [
            'コーヒー' => [
                ['本日のブレンド', 520, '中深煎りの豆を、一杯ずつ淹れます。', 'blend', false],
                ['カフェラテ', 600, 'きめ細かいミルクを合わせました。', 'latte', false],
            ],
            'その他の飲みもの' => [
                ['抹茶ラテ', 650, '甘さは控えめです。', 'matcha', false],
                ['自家製レモネード', 580, null, null, false],
            ],
            '焼き菓子とケーキ' => [
                ['ベイクドチーズケーキ', 550, '低い温度でじっくり焼き上げます。', 'cheesecake', false],
                ['チョコレートケーキ', 580, 'ほろ苦いチョコレートを使いました。', 'chocolate', true],
                ['プレーンスコーン', 380, '自家製のジャムを添えてお出しします。', 'scone', false],
            ],
        ];

        foreach (array_keys($menu) as $categoryOrder => $categoryName) {
            $category = MenuCategory::create(['name' => $categoryName, 'sort_order' => $categoryOrder + 1]);

            foreach ($menu[$categoryName] as $order => [$name, $price, $description, $image, $isSoldOut]) {
                $category->items()->create([
                    'name' => $name,
                    'price' => $price,
                    'description' => $description,
                    'image_id' => $image ? $images["media/seed-{$image}.webp"] : null,
                    'is_sold_out' => $isSoldOut,
                    'sort_order' => $order + 1,
                ]);
            }
        }
    }
}
