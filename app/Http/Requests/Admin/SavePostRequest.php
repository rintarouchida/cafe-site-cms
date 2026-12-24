<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\PostBodySanitizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePostRequest extends FormRequest
{
    private const int MAX_BODY_BYTES = 65_535;

    public function authorize(): bool
    {
        return $this->user()?->can('update', Post::class) ?? false;
    }

    /**
     * 検証も保存も、無害化した後の本文に対して行う。
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('body'))) {
            $this->merge(['body' => app(PostBodySanitizer::class)->sanitize($this->input('body'))]);
        }
    }

    /**
     * @return array<string, array<int, Closure|ValidationRule|\Stringable|string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable', 'string', 'max:120', 'regex:/\A[A-Za-z0-9]+(-[A-Za-z0-9]+)*\z/',
                Rule::unique(Post::class)->ignore($this->route('post')),
            ],
            'body' => ['required', 'string', $this->bodyRule(...)],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'thumbnail_id' => ['nullable', 'integer', 'exists:media,id'],
        ];
    }

    private function bodyRule(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        if (trim(html_entity_decode(strip_tags($value)), " \n\r\t\v\0\u{A0}") === '') {
            $fail(':attributeを入力してください。');
        }

        if (strlen($value) > self::MAX_BODY_BYTES) {
            $fail(':attributeが長すぎます。約2万字以内にしてください。');
        }
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'タイトル',
            'slug' => 'ページのURL',
            'body' => '本文',
            'status' => '公開の状態',
            'thumbnail_id' => '画像',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['slug.regex' => ':attributeは半角の英数字とハイフンで入力してください。例:winter-menu'];
    }
}
