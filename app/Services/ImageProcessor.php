<?php

namespace App\Services;

use App\Models\Media;
use GdImage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * 受け付けた画像から、公開用のWebPを2種類作る。
 * 描き直して保存するため、Exif情報(撮影場所など)は残らない。
 */
class ImageProcessor
{
    public const int LARGE = 1600;

    public const int THUMB = 480;

    private const int QUALITY = 80;

    /**
     * @return array{path: string, thumb_path: string, width: int, height: int}
     *
     * @throws RuntimeException 画像として読み込めないとき
     */
    public function store(string $source, ?string $name = null): array
    {
        $original = $this->load($source);

        // 元の大きさのまま回転するとメモリを多く使うため、先に縮小する
        $large = $this->resize($original, self::LARGE);
        unset($original);
        $large = $this->orient($large, $this->orientation($source));
        $thumb = $this->resize($large, self::THUMB);

        $name ??= Str::random(40);
        $path = "media/{$name}.webp";
        $thumbPath = "media/{$name}-480.webp";

        $this->save($large, $path);
        $this->save($thumb, $thumbPath);

        return [
            'path' => $path,
            'thumb_path' => $thumbPath,
            'width' => imagesx($large),
            'height' => imagesy($large),
        ];
    }

    /**
     * 長辺を上限に収めた幅と高さ。拡大はしない。
     *
     * @return array{int<1, max>, int<1, max>}
     */
    public static function fit(int $width, int $height, int $longSide): array
    {
        $scale = min(1, $longSide / max($width, $height));

        return [max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale))];
    }

    private function type(string $source): ?int
    {
        $info = @getimagesize($source);

        return $info ? $info[2] : null;
    }

    private function load(string $source): GdImage
    {
        $image = match ($this->type($source)) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default => false,
        };

        return $image ?: throw new RuntimeException('画像を読み込めませんでした。');
    }

    private function resize(GdImage $image, int $longSide): GdImage
    {
        [$width, $height] = self::fit(imagesx($image), imagesy($image), $longSide);

        $resized = imagecreatetruecolor($width, $height) ?: throw new RuntimeException('画像を縮小できませんでした。');
        // 透明な部分を保つ
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        return $resized;
    }

    private function orientation(string $source): int
    {
        if ($this->type($source) !== IMAGETYPE_JPEG) {
            return 1;
        }

        $exif = @exif_read_data($source);

        return is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
    }

    /**
     * Exifの「向き」に合わせて、画素そのものを回転、反転する。
     */
    private function orient(GdImage $image, int $orientation): GdImage
    {
        $angle = match ($orientation) {
            3, 4 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $image = imagerotate($image, $angle, 0) ?: throw new RuntimeException('画像を回転できませんでした。');
            imagesavealpha($image, true);
        }

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }

    private function save(GdImage $image, string $path): void
    {
        ob_start();
        $encoded = imagewebp($image, null, self::QUALITY);
        $contents = (string) ob_get_clean();

        if (! $encoded || ! Media::disk()->put($path, $contents)) {
            throw new RuntimeException('画像を保存できませんでした。');
        }
    }
}
