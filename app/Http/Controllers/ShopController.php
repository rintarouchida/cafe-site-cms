<?php

namespace App\Http\Controllers;

use App\Models\BusinessHour;
use App\Models\ShopSetting;
use App\Models\SpecialClosure;
use Illuminate\Contracts\View\View;

class ShopController extends Controller
{
    public function __invoke(): View
    {
        return view('public.shop', [
            'shop' => ShopSetting::current(),
            'hours' => BusinessHour::query()->orderBy('weekday')->get(),
            'closures' => SpecialClosure::query()->upcoming()->get(),
        ]);
    }
}
