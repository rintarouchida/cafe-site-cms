<?php

namespace App\Http\Requests\Admin;

use App\Models\MenuItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', MenuItem::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|\Stringable|string>>
     */
    public function rules(): array
    {
        return [
            'menu_category_id' => ['required', 'integer', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0', 'max:9999999'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_sold_out' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'menu_category_id' => 'カテゴリ',
            'name' => '商品名',
            'price' => '価格',
            'description' => '説明',
            'image_id' => '画像',
            'is_sold_out' => '品切れ',
            'sort_order' => '表示順',
        ];
    }
}
