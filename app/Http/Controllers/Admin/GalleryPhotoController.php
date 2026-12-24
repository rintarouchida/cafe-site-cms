<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryPhotoRequest;
use App\Http\Requests\Admin\UpdateGalleryPhotoRequest;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class GalleryPhotoController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', GalleryPhoto::class);

        return Inertia::render('admin/gallery/Index', [
            'photos' => GalleryPhoto::query()->ordered()->with('media')->get()
                ->map(fn (GalleryPhoto $photo) => [
                    ...$photo->only(['id', 'caption', 'is_visible', 'sort_order']),
                    'image' => $photo->media->toPicker(),
                ]),
        ]);
    }

    public function store(StoreGalleryPhotoRequest $request): RedirectResponse
    {
        // 新しい写真は末尾に置く
        GalleryPhoto::create([
            ...$request->validated(),
            'sort_order' => min(9999, (int) GalleryPhoto::query()->max('sort_order') + 1),
        ]);

        return $this->done('写真を追加しました。');
    }

    public function update(UpdateGalleryPhotoRequest $request, GalleryPhoto $galleryPhoto): RedirectResponse
    {
        $galleryPhoto->update($request->validated());

        return $this->done('写真の設定を保存しました。');
    }

    public function destroy(GalleryPhoto $galleryPhoto): RedirectResponse
    {
        Gate::authorize('delete', $galleryPhoto);

        $galleryPhoto->delete();

        return $this->done('ギャラリーから外しました。画像そのものは残っています。');
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('admin.gallery.index');
    }
}
