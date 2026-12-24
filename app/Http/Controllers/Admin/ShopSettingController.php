<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateShopSettingRequest;
use App\Models\BusinessHour;
use App\Models\ShopSetting;
use App\Models\SpecialClosure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ShopSettingController extends Controller
{
    public function edit(): Response
    {
        Gate::authorize('update', ShopSetting::class);

        return Inertia::render('admin/shop/Edit', [
            'shop' => ShopSetting::current()->only([
                'name', 'introduction', 'address', 'phone', 'notification_email',
            ]),
            'hours' => BusinessHour::query()
                ->orderBy('weekday')
                ->get(['weekday', 'open_time', 'close_time', 'is_closed']),
            'closures' => SpecialClosure::query()
                ->where('date', '>=', today()->toDateString())
                ->orderBy('date')
                ->get()
                ->map(fn (SpecialClosure $closure) => [
                    'id' => $closure->id,
                    'date' => $closure->date->isoFormat('YYYY年M月D日(ddd)'),
                    'reason' => $closure->reason,
                ]),
            'today' => today()->toDateString(),
        ]);
    }

    public function update(UpdateShopSettingRequest $request): RedirectResponse
    {
        ShopSetting::current()->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => '基本情報を保存しました。']);

        return to_route('admin.shop.edit');
    }
}
