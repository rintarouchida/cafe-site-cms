<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->target();

        return ($target ? $this->user()?->can('update', $target) : $this->user()?->can('create', User::class)) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($this->target())],
            'role' => ['required', Rule::enum(UserRole::class), $this->ownRoleIsKept(...)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => '名前', 'role' => '権限'];
    }

    public function role(): UserRole
    {
        return UserRole::from($this->validated('role'));
    }

    private function ownRoleIsKept(string $attribute, mixed $value, Closure $fail): void
    {
        $target = $this->target();

        if ($target && $value !== $target->role->value && ! $this->user()?->can('changeRole', $target)) {
            $fail('自分の権限は変更できません。');
        }
    }

    private function target(): ?User
    {
        $target = $this->route('user');

        return $target instanceof User ? $target : null;
    }
}
