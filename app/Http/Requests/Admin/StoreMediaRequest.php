<?php

namespace App\Http\Requests\Admin;

use App\Models\Media;
use App\Rules\PhotoFile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Media::class) ?? false;
    }

    /**
     * @return array<string, array<int, ValidationRule|\Stringable|string>>
     */
    public function rules(): array
    {
        return [
            'image' => ['bail', 'required', 'file', 'max:10240', 'mimetypes:image/jpeg,image/png,image/webp', new PhotoFile],
            'alt' => ['nullable', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'image' => '画像',
            'alt' => '画像の説明',
        ];
    }
}
