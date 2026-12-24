<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use App\Models\ShopSetting;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        ShopSetting::create([
            'name' => 'サンプル珈琲店',
            'introduction' => '自家焙煎の珈琲と、手作りの焼き菓子をお楽しみいただける小さな喫茶店です。',
            'address' => '東京都見本区架空町1-2-3',
            'phone' => '00-0000-0000',
            'notification_email' => 'shop@example.com',
        ]);

        // 水曜定休。土日は1時間早く開ける
        foreach (range(0, 6) as $weekday) {
            $isClosed = $weekday === 3;

            BusinessHour::create([
                'weekday' => $weekday,
                'open_time' => $isClosed ? null : (in_array($weekday, [0, 6], true) ? '09:00' : '10:00'),
                'close_time' => $isClosed ? null : '19:00',
                'is_closed' => $isClosed,
            ]);
        }
    }
}
