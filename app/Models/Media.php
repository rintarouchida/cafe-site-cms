<?php

namespace App\Models;

use App\Policies\ContentPolicy;
use App\Services\ImageProcessor;
use Database\Factories\MediaFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

/**
 * 登録した画像。
 *
 * @property int $id
 * @property string $path 長辺1600px
 * @property string $thumb_path 長辺480px
 * @property string|null $alt
 * @property int $width
 * @property int $height
 */
#[Fillable(['path', 'thumb_path', 'alt', 'width', 'height'])]
#[UsePolicy(ContentPolicy::class)]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory;

    /** usages() で使う関連 */
    public const array USAGE_RELATIONS = ['menuItems', 'galleryPhoto', 'posts'];

    protected $table = 'media';

    public static function disk(): Filesystem
    {
        return Storage::disk(config('filesystems.media'));
    }

    /**
     * @return HasMany<MenuItem, $this>
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'image_id');
    }

    /**
     * @return HasOne<GalleryPhoto, $this>
     */
    public function galleryPhoto(): HasOne
    {
        return $this->hasOne(GalleryPhoto::class);
    }

    /**
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'thumbnail_id');
    }

    /**
     * 使用箇所。1つでもあれば削除できない。
     *
     * @return list<string>
     */
    public function usages(): array
    {
        $this->loadMissing(self::USAGE_RELATIONS);

        return [
            ...$this->menuItems->map(fn (MenuItem $item) => "メニュー「{$item->name}」")->values()->all(),
            ...($this->galleryPhoto ? ['ギャラリー'] : []),
            ...$this->posts->map(fn (Post $post) => "お知らせ「{$post->title}」")->values()->all(),
        ];
    }

    public function url(): string
    {
        return self::disk()->url($this->path);
    }

    public function thumbUrl(): string
    {
        return self::disk()->url($this->thumb_path);
    }

    /**
     * 長辺480px版の幅。
     */
    public function thumbWidth(): int
    {
        return ImageProcessor::fit($this->width, $this->height, ImageProcessor::THUMB)[0];
    }

    /**
     * 管理画面に渡す形。
     *
     * @return array{id: int, thumb_url: string, alt: string|null}
     */
    public function toPicker(): array
    {
        return ['id' => $this->id, 'thumb_url' => $this->thumbUrl(), 'alt' => $this->alt];
    }
}
