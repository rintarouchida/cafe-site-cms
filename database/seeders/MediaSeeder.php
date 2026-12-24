<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Services\ImageProcessor;
use GdImage;
use Illuminate\Database\Seeder;

/**
 * 仮の画像。素材の利用条件を気にせず使えるよう、プログラムで描く。
 * 保存名を固定し、何度実行しても同じファイルを上書きする。
 */
class MediaSeeder extends Seeder
{
    public function run(ImageProcessor $processor): void
    {
        // 名前 => [説明, 背景, 皿, 中身, 形]
        $images = [
            'blend' => ['木のテーブルに置いた珈琲', 0xC8A27C, 0xFFFDF8, 0x4A2C1A, 'cup'],
            'latte' => ['ミルクたっぷりのカフェラテ', 0xD9C7AE, 0xFFFFFF, 0xC79A6B, 'cup'],
            'matcha' => ['抹茶ラテ', 0xE9E0CF, 0xFFFFFF, 0x8FA86B, 'cup'],
            'cheesecake' => ['切り分けたチーズケーキ', 0xA9B59A, 0xFFFDF8, 0xF0D58C, 'cake'],
            'chocolate' => ['切り分けたチョコレートケーキ', 0xE6D3BE, 0xFFFFFF, 0x5B3422, 'cake'],
            'scone' => ['焼きたてのスコーン', 0x8B6A4E, 0xF7EFE2, 0xD9A860, 'scone'],
        ];

        foreach ($images as $name => [$alt, $background, $plate, $content, $shape]) {
            $file = tempnam(sys_get_temp_dir(), 'seed');
            imagepng($this->draw($background, $plate, $content, $shape), $file);

            Media::create([...$processor->store($file, "seed-{$name}"), 'alt' => $alt]);

            unlink($file);
        }
    }

    private function draw(int $background, int $plate, int $content, string $shape): GdImage
    {
        $image = imagecreatetruecolor(1600, 1200);
        imagefill($image, 0, 0, $background);

        // 木目に見える横の線と、皿の影
        $line = (int) imagecolorallocatealpha($image, 60, 40, 25, 112);
        for ($y = 0; $y < 1200; $y += 150) {
            imagefilledrectangle($image, 0, $y, 1600, $y + 5, $line);
        }
        imagefilledellipse($image, 825, 635, 960, 960, (int) imagecolorallocatealpha($image, 40, 25, 15, 95));
        imagefilledellipse($image, 800, 600, 940, 940, $plate);
        imagefilledellipse($image, 800, 600, 700, 700, (int) imagecolorallocatealpha($image, 120, 95, 70, 112));

        match ($shape) {
            'cup' => $this->cup($image, $plate, $content),
            'cake' => imagefilledpolygon($image, [560, 780, 800, 330, 1060, 780], $content),
            default => array_map(
                fn (array $at) => imagefilledellipse($image, $at[0], $at[1], 290, 250, $content),
                [[670, 520], [940, 560], [780, 760]],
            ),
        };

        return $image;
    }

    private function cup(GdImage $image, int $plate, int $content): void
    {
        imagefilledrectangle($image, 1020, 560, 1200, 640, $plate);
        imagefilledellipse($image, 800, 600, 560, 560, $plate);
        imagefilledellipse($image, 800, 600, 480, 480, $content);
        imagefilledellipse($image, 740, 540, 170, 110, (int) imagecolorallocatealpha($image, 255, 255, 255, 85));
    }
}
