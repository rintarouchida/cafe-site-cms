<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostVisibility;
use App\Models\Post;
use App\Services\PostBodySanitizer;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePostRequest extends FormRequest
{
    /** 日時の入力欄(datetime-local)の形式 */
    public const string DATE_FORMAT = 'Y-m-d\TH:i';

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
            'visibility' => ['required', Rule::enum(PostVisibility::class), $this->visibilityRule(...)],
            'scheduled_at' => [
                'bail', 'exclude_unless:visibility,scheduled', 'required', 'date_format:'.self::DATE_FORMAT, $this->scheduledAtRule(...),
            ],
            'thumbnail_id' => ['nullable', 'integer', 'exists:media,id'],
        ];
    }

    /**
     * 公開の状態以外の、そのまま保存する項目。
     *
     * @return array<string, mixed>
     */
    public function content(): array
    {
        return $this->safe()->only(['title', 'body', 'thumbnail_id']);
    }

    public function visibility(): PostVisibility
    {
        return PostVisibility::from($this->validated('visibility'));
    }

    public function scheduledAt(): ?CarbonImmutable
    {
        $value = $this->validated('scheduled_at');

        return $value === null ? null : CarbonImmutable::parse($value);
    }

    private function visibilityRule(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === PostVisibility::Scheduled->value && $this->isPublishedPost() && ! $this->keepsSchedule()) {
            $fail('一度公開したお知らせは、予約にできません。');
        }
    }

    private function scheduledAtRule(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->isPublishedPost() && CarbonImmutable::parse($value)->lessThanOrEqualTo(now())) {
            $fail(':attributeは現在より後にしてください。');
        }
    }

    private function isPublishedPost(): bool
    {
        $post = $this->route('post');

        return $post instanceof Post && $post->hasBeenPublished();
    }

    /**
     * 編集している間に予約の時刻が来て、日時を変えずに保存した場合。公開済みとして扱う。
     */
    private function keepsSchedule(): bool
    {
        $post = $this->route('post');

        return $post instanceof Post && $post->visibility() === PostVisibility::Published
            && $post->published_at?->format(self::DATE_FORMAT) === $this->input('scheduled_at');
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
            'visibility' => '公開の状態',
            'scheduled_at' => '公開する日時',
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
