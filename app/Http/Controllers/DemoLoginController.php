<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * デモでだけ使える、入力なしのログイン。
 */
class DemoLoginController extends Controller
{
    public function __invoke(Request $request, UserRole $role): RedirectResponse
    {
        abort_unless(config('app.demo') === true, 404);

        Auth::login(User::query()->where('role', $role)->orderBy('id')->firstOrFail());
        $request->session()->regenerate();

        return to_route('admin.dashboard');
    }
}
