<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaRequest;
use App\Http\Requests\Admin\UpdateMediaRequest;
use App\Models\Media;
use App\Services\ImageProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class MediaController extends Controller
{
    private const int PER_PAGE = 24;

    public function index(): Response
    {
        Gate::authorize('viewAny', Media::class);

        return Inertia::render('admin/media/Index', [
            'media' => Media::query()
                ->with(Media::USAGE_RELATIONS)
                ->latest('id')
                ->paginate(self::PER_PAGE)
                ->through(fn (Media $media) => [...$media->toPicker(), 'usages' => $media->usages()]),
        ]);
    }

    /**
     * 編集画面の「画像を選ぶ」で使う一覧。
     */
    public function picker(): JsonResponse
    {
        Gate::authorize('viewAny', Media::class);

        return response()->json(
            Media::query()->latest('id')->paginate(self::PER_PAGE)->through(fn (Media $media) => $media->toPicker()),
        );
    }

    public function store(StoreMediaRequest $request, ImageProcessor $processor): RedirectResponse|JsonResponse
    {
        try {
            $image = $processor->store($request->file('image')->getPathname());
        } catch (RuntimeException $e) {
            report($e);

            throw ValidationException::withMessages(['image' => 'この画像は読み込めませんでした。別の画像でお試しください。']);
        }

        $media = Media::create([...$image, 'alt' => $request->validated('alt')]);

        if ($request->expectsJson()) {
            return response()->json($media->toPicker(), 201);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => '画像を登録しました。']);

        return to_route('admin.media.index');
    }

    public function update(UpdateMediaRequest $request, Media $media): RedirectResponse
    {
        $media->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => '画像の説明を保存しました。']);

        return back();
    }

    public function destroy(Media $media): RedirectResponse
    {
        Gate::authorize('delete', $media);

        if ($usages = $media->usages()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => '使用中のため削除できません:'.implode('、', $usages)]);

            return back();
        }

        $media->delete();
        Media::disk()->delete([$media->path, $media->thumb_path]);

        Inertia::flash('toast', ['type' => 'success', 'message' => '画像を削除しました。']);

        return back();
    }
}
