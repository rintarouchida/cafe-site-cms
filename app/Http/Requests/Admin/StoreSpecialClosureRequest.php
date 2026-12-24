<?php

namespace App\Http\Requests\Admin;

use App\Models\SpecialClosure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSpecialClosureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', SpecialClosure::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'unique:special_closures,date'],
            'reason' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date' => '休業日',
            'reason' => '理由',
        ];
    }
}
