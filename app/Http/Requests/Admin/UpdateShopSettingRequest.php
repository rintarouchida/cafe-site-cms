<?php

namespace App\Http\Requests\Admin;

use App\Models\ShopSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShopSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', ShopSetting::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'introduction' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/\A[0-9+() -]+\z/'],
            'notification_email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => '店名',
            'introduction' => '紹介文',
            'address' => '住所',
            'phone' => '電話番号',
            'notification_email' => '通知先メールアドレス',
        ];
    }
}
