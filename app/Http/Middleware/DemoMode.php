<?php

namespace App\Http\Middleware;

use App\Support\DemoVisitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * デモ(DEMO_MODE=true)で、閲覧者を見分け、使わせない操作を止める。
 */
class DemoMode
{
    private const string MESSAGE = 'デモでは、この操作はできません。';

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.demo')) {
            return $next($request);
        }

        $visitor = $request->cookie(DemoVisitor::KEY);
        $visitor = is_string($visitor) && Str::isUuid($visitor) ? $visitor : (string) Str::uuid();
        $request->attributes->set(DemoVisitor::KEY, $visitor);
        // データは毎日消えるため、Cookieも1日で切れるようにする
        Cookie::queue(DemoVisitor::KEY, $visitor, 60 * 24);

        if ($request->routeIs('login.store', 'password.*')) {
            return to_route('login');
        }

        if ($request->routeIs(
            'admin.media.store', 'admin.media.destroy',
            'admin.users.create', 'admin.users.store', 'admin.users.edit', 'admin.users.update', 'admin.users.destroy',
        )) {
            if ($request->expectsJson()) {
                return response()->json(['message' => self::MESSAGE], Response::HTTP_FORBIDDEN);
            }

            Inertia::flash('toast', ['type' => 'info', 'message' => self::MESSAGE]);

            return back(Response::HTTP_SEE_OTHER, fallback: route('admin.dashboard'));
        }

        return $next($request);
    }
}
