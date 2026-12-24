<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessHoursRequest;
use App\Models\BusinessHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BusinessHourController extends Controller
{
    public function update(UpdateBusinessHoursRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('hours') as $row) {
                BusinessHour::query()->where('weekday', $row['weekday'])->firstOrFail()->update([
                    'is_closed' => $row['is_closed'],
                    'open_time' => $row['open_time'] ?? null,
                    'close_time' => $row['close_time'] ?? null,
                ]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => '営業時間を保存しました。']);

        return to_route('admin.shop.edit');
    }
}
