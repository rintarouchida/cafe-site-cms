<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiting();

        // デモでは、どの送信方法でもメールを送らない
        Event::listen(MessageSending::class, fn (): ?bool => config('app.demo') ? false : null);
    }

    private function configureRateLimiting(): void
    {
        // 入力内容はセッションに残っているため、確認画面に戻せばそのまま再送できる
        RateLimiter::for('contact', fn (Request $request) => Limit::perMinute(3)
            ->by((string) $request->ip())
            ->response(fn () => to_route('contact.confirm')->withErrors([
                'send' => '短い時間に送信が続いたため、受け付けられませんでした。1分ほどおいて、もう一度お試しください。',
            ])));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
