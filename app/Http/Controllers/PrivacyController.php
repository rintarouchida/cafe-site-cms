<?php

namespace App\Http\Controllers;

use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;

class PrivacyController extends Controller
{
    public function __invoke(): View
    {
        return view('public.privacy', ['shop' => ShopSetting::current()]);
    }
}
