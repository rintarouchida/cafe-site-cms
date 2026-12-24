<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('public.news.index', [
            'shop' => ShopSetting::current(),
            'posts' => Post::query()->published()->with('thumbnail')->paginate(10),
        ]);
    }

    public function show(string $slug): View
    {
        return view('public.news.show', [
            'shop' => ShopSetting::current(),
            'post' => Post::query()->published()->with('thumbnail')->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
