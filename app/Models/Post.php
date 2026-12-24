<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Enums\PostVisibility;
use App\Policies\ContentPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * お知らせ。
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property string $slug
 * @property string $body 無害化済みのHTML
 * @property PostStatus $status
 * @property CarbonImmutable|null $published_at
 * @property int|null $thumbnail_id
 */
#[Fillable(['title', 'slug', 'body', 'status', 'thumbnail_id'])]
#[UsePolicy(ContentPolicy::class)]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        // 最初に公開した日時だけを記録し、再公開しても変えない
        static::saving(function (self $post) {
            if ($post->status === PostStatus::Published) {
                $post->published_at ??= CarbonImmutable::now();
            }
        });
    }

    /**
     * 一度でも公開サイトに出たことがあるか。今は下書きの場合も含む。
     */
    public function hasBeenPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lessThanOrEqualTo(now());
    }

    public function visibility(): PostVisibility
    {
        return match (true) {
            $this->status === PostStatus::Draft => PostVisibility::Draft,
            $this->hasBeenPublished() => PostVisibility::Published,
            default => PostVisibility::Scheduled,
        };
    }

    /**
     * 公開の状態を変える。一度公開したものは、最初の公開日時を変えない。
     */
    public function changeVisibility(PostVisibility $visibility, ?CarbonImmutable $scheduledAt = null): void
    {
        $this->status = $visibility === PostVisibility::Draft ? PostStatus::Draft : PostStatus::Published;

        if (! $this->hasBeenPublished()) {
            $this->published_at = match ($visibility) {
                PostVisibility::Draft => null,
                PostVisibility::Scheduled => $scheduledAt,
                PostVisibility::Published => CarbonImmutable::now(),
            };
        }
    }

    /**
     * 管理画面の一覧に出す項目。
     *
     * @return array<string, mixed>
     */
    public function toSummary(): array
    {
        return [
            ...$this->only(['id', 'title', 'slug']),
            'visibility' => $this->visibility(),
            'published_at' => $this->published_at?->isoFormat('YYYY年M月D日 HH:mm'),
        ];
    }

    public static function generateSlug(): string
    {
        return now()->format('Ymd').'-'.Str::lower(Str::random(8));
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * 公開サイトに出すお知らせを、新しい順に並べる。
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', PostStatus::Published)
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->latest('id');
    }

    /**
     * 検索結果などに使う、装飾のない短い文。
     */
    public function excerpt(): string
    {
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $this->body)), ENT_QUOTES | ENT_HTML5);

        return Str::limit(Str::squish($text), 100);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'published_at' => 'immutable_datetime',
        ];
    }
}
