<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * 曜日ごとの営業時間。7行固定。
 *
 * @property int $id
 * @property int $weekday 0=日曜〜6=土曜
 * @property string|null $open_time
 * @property string|null $close_time
 * @property bool $is_closed
 */
#[Fillable(['weekday', 'open_time', 'close_time', 'is_closed'])]
class BusinessHour extends Model
{
    /**
     * @return Attribute<string|null, string|null>
     */
    protected function openTime(): Attribute
    {
        return Attribute::get(fn (?string $value) => self::withoutSeconds($value));
    }

    /**
     * @return Attribute<string|null, string|null>
     */
    protected function closeTime(): Attribute
    {
        return Attribute::get(fn (?string $value) => self::withoutSeconds($value));
    }

    /**
     * 公開サイトに出す文。
     */
    public function label(): string
    {
        return $this->is_closed ? '定休日' : "{$this->open_time}〜{$this->close_time}";
    }

    private static function withoutSeconds(?string $time): ?string
    {
        return $time === null ? null : substr($time, 0, 5);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weekday' => 'integer',
            'is_closed' => 'boolean',
        ];
    }
}
