<?php

namespace App\Http\Requests\Admin;

use App\Models\BusinessHour;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', BusinessHour::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'hours' => ['required', 'array', 'list', 'size:7'],
            'hours.*.weekday' => ['required', 'integer', 'between:0,6', 'distinct'],
            'hours.*.is_closed' => ['required', 'boolean'],
            // 休みの曜日の時刻は受け取らず、空で保存する
            'hours.*.open_time' => ['exclude_if:hours.*.is_closed,true', 'required', 'date_format:H:i'],
            'hours.*.close_time' => ['exclude_if:hours.*.is_closed,true', 'required', 'date_format:H:i', 'after:hours.*.open_time'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hours' => '営業時間',
            'hours.*.weekday' => '曜日',
            'hours.*.is_closed' => '休み',
            'hours.*.open_time' => '開店時刻',
            'hours.*.close_time' => '閉店時刻',
        ];
    }
}
