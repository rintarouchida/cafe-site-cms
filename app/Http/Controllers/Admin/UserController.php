<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    private const string LAST_ADMIN = '管理者が1人もいなくなるため、変更できません。';

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        return Inertia::render('admin/users/Index', [
            'users' => User::query()->orderBy('id')->paginate(20)->through(fn (User $user) => [
                ...$user->only(['id', 'name', 'email', 'role']),
                'role_label' => $user->role->label(),
                'can_delete' => $request->user()?->can('delete', $user) ?? false,
            ]),
            'invitationFailed' => $request->session()->get('invitation_failed'),
            'loginUrl' => route('login'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', User::class);

        return $this->form(null, true);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email']));
        $user->role = $request->role();
        // 本人がメールから設定するまで、誰も知らない値にしておく
        $user->password = Str::random(40);
        $user->save();

        if (! $user->sendInvitation()) {
            return to_route('admin.users.index')->with('invitation_failed', $user->name);
        }

        return $this->done('追加しました。本人にパスワード設定用のメールを送りました。');
    }

    public function edit(Request $request, User $user): Response
    {
        Gate::authorize('update', $user);

        return $this->form($user, $request->user()?->can('changeRole', $user) ?? false);
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        DB::transaction(function () use ($request, $user) {
            if ($request->role() !== UserRole::Admin && $this->isLastAdmin($user)) {
                throw ValidationException::withMessages(['role' => self::LAST_ADMIN]);
            }

            $user->fill($request->safe()->only(['name', 'email']));
            $user->role = $request->role();
            $user->save();
        });

        return $this->done('スタッフの情報を保存しました。');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $deleted = DB::transaction(fn () => ! $this->isLastAdmin($user) && $user->delete());

        if (! $deleted) {
            return $this->done(self::LAST_ADMIN, 'error');
        }

        Password::broker()->deleteToken($user);

        return $this->done('スタッフを削除しました。');
    }

    /**
     * 2人の管理者が同時に互いを外しても0人にならないよう、管理者の行をロックして最新の状態で判定する。
     */
    private function isLastAdmin(User $user): bool
    {
        $adminIds = User::query()->where('role', UserRole::Admin)->lockForUpdate()->pluck('id');

        return $adminIds->count() === 1 && $adminIds->contains($user->id);
    }

    private function form(?User $user, bool $canChangeRole): Response
    {
        return Inertia::render('admin/users/Form', [
            'user' => $user?->only(['id', 'name', 'email', 'role']),
            'roles' => array_map(fn (UserRole $role) => ['value' => $role->value, 'label' => $role->label()], UserRole::cases()),
            'canChangeRole' => $canChangeRole,
        ]);
    }

    private function done(string $message, string $type = 'success'): RedirectResponse
    {
        Inertia::flash('toast', ['type' => $type, 'message' => $message]);

        return to_route('admin.users.index');
    }
}
