<?php

namespace App\Http\Controllers;

use App\Models\ShopSetting;
use App\Services\TodayBusinessHours;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(TodayBusinessHours $todayBusinessHours): View
    {
        return view('public.home', [
            'shop' => ShopSetting::current(),
            'todayHours' => $todayBusinessHours->label(),
        ]);
    }
}
