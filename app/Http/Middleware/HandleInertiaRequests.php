<?php

namespace App\Http\Middleware;

use App\Models\ShopSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'demo' => (bool) config('app.demo'),
            'auth' => [
                'user' => $request->user()?->only(['id', 'name', 'email', 'role']),
                // 表示の切り替え用。可否の判定は、必ずサーバー側のPolicyで行う
                'can' => [
                    'manageShop' => $request->user()?->can('update', ShopSetting::class) ?? false,
                    'manageUsers' => $request->user()?->can('viewAny', User::class) ?? false,
                ],
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
