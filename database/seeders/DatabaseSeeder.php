<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ShopSeeder::class,
            MediaSeeder::class,
            MenuSeeder::class,
            GallerySeeder::class,
            PostSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
