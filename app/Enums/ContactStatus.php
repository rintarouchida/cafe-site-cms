<?php

namespace App\Enums;

enum ContactStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::New => '未対応',
            self::InProgress => '対応中',
            self::Done => '完了',
        };
    }

    /**
     * 画面の選択肢。
     *
     * @return array<int, array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(fn (self $status) => ['value' => $status->value, 'label' => $status->label()], self::cases());
    }
}
