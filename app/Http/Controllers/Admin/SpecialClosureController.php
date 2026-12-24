<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSpecialClosureRequest;
use App\Models\SpecialClosure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class SpecialClosureController extends Controller
{
    public function store(StoreSpecialClosureRequest $request): RedirectResponse
    {
        SpecialClosure::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => '臨時休業日を追加しました。']);

        return to_route('admin.shop.edit');
    }

    public function destroy(SpecialClosure $specialClosure): RedirectResponse
    {
        Gate::authorize('delete', $specialClosure);

        $specialClosure->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => '臨時休業日を削除しました。']);

        return to_route('admin.shop.edit');
    }
}
