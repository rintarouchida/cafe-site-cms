<?php

namespace App\Http\Controllers;

use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;

/**
 * 制作紹介ページ。店舗のサイトには不要なため、デモでだけ公開する。
 */
class WorksController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(config('app.demo') === true, 404);

        return view('public.works', ['shop' => ShopSetting::current()]);
    }
}
