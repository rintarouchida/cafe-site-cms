<?php

namespace App\Services;

use App\Models\BusinessHour;
use App\Models\SpecialClosure;

class TodayBusinessHours
{
    /**
     * 公開サイトに出す「本日の営業」。臨時休業日を、曜日の営業時間より優先する。
     */
    public function label(): string
    {
        $today = today();

        if (SpecialClosure::query()->where('date', $today->toDateString())->exists()) {
            return '臨時休業';
        }

        return BusinessHour::query()->where('weekday', $today->dayOfWeek)->firstOrFail()->label();
    }
}
