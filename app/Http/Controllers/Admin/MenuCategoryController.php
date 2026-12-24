<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMenuCategoryRequest;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class MenuCategoryController extends Controller
{
    public function store(SaveMenuCategoryRequest $request): RedirectResponse
    {
        MenuCategory::create($request->validated());

        return $this->done('カテゴリを追加しました。');
    }

    public function update(SaveMenuCategoryRequest $request, MenuCategory $menuCategory): RedirectResponse
    {
        $menuCategory->update($request->validated());

        return $this->done('カテゴリを保存しました。');
    }

    public function destroy(MenuCategory $menuCategory): RedirectResponse
    {
        Gate::authorize('delete', $menuCategory);

        if ($menuCategory->items()->exists()) {
            return $this->done('商品が残っているため、カテゴリを削除できません。先に商品を削除するか、別のカテゴリに移してください。', 'error');
        }

        $menuCategory->delete();

        return $this->done('カテゴリを削除しました。');
    }

    private function done(string $message, string $type = 'success'): RedirectResponse
    {
        Inertia::flash('toast', ['type' => $type, 'message' => $message]);

        return to_route('admin.menu.index');
    }
}
