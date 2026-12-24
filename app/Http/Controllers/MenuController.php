<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;

class MenuController extends Controller
{
    public function __invoke(): View
    {
        return view('public.menu', [
            'shop' => ShopSetting::current(),
            'categories' => MenuCategory::query()->ordered()->has('items')->with('items.image')->get(),
        ]);
    }
}
