<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * 中身を読んで、受け付ける形式と大きさか確かめる。
 */
class PhotoFile implements ValidationRule
{
    private const int MAX_SIDE = 6000;

    private const int MAX_PIXELS = 25_000_000;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $info = $value instanceof UploadedFile ? @getimagesize($value->getPathname()) : false;

        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            $fail(':attributeはJPEG、PNG、WebPのいずれかにしてください。');

            return;
        }

        [$width, $height] = $info;

        if (max($width, $height) > self::MAX_SIDE || $width * $height > self::MAX_PIXELS) {
            $fail(':attributeが大きすぎます。長い辺を6000px以下、全体を2,500万画素以下にしてください。');
        }
    }
}
