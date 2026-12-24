<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MenuItemController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', MenuItem::class);

        return Inertia::render('admin/menu/Index', [
            'categories' => MenuCategory::query()->ordered()->with('items.image')->get()
                ->map(fn (MenuCategory $category) => [
                    ...$category->only(['id', 'name', 'sort_order']),
                    'items' => $category->items->map(fn (MenuItem $item) => [
                        ...$item->only(['id', 'name', 'price', 'is_sold_out']),
                        'thumb_url' => $item->image?->thumbUrl(),
                    ]),
                ]),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', MenuItem::class);

        return $this->form(null);
    }

    public function store(SaveMenuItemRequest $request): RedirectResponse
    {
        MenuItem::create($request->validated());

        return $this->done('商品を追加しました。');
    }

    public function edit(MenuItem $menuItem): Response
    {
        Gate::authorize('update', $menuItem);

        return $this->form($menuItem->load('image'));
    }

    public function update(SaveMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update($request->validated());

        return $this->done('商品を保存しました。');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        Gate::authorize('delete', $menuItem);

        $menuItem->delete();

        return $this->done('商品を削除しました。');
    }

    private function form(?MenuItem $item): Response
    {
        return Inertia::render('admin/menu/ItemForm', [
            'item' => $item?->only([
                'id', 'menu_category_id', 'name', 'price', 'description', 'is_sold_out', 'sort_order',
            ]),
            'image' => $item?->image?->toPicker(),
            'categories' => MenuCategory::query()->ordered()->get(['id', 'name']),
        ]);
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('admin.menu.index');
    }
}
