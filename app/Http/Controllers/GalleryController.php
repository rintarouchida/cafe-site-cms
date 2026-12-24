<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function __invoke(): View
    {
        return view('public.gallery', [
            'shop' => ShopSetting::current(),
            'photos' => GalleryPhoto::query()->visible()->ordered()->with('media')->get(),
        ]);
    }
}
