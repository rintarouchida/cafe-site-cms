<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Post::class);

        return Inertia::render('admin/posts/Index', [
            'posts' => Post::query()->latest('id')->paginate(20)->through(fn (Post $post) => $post->toSummary()),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Post::class);

        return $this->form(null);
    }

    public function store(SavePostRequest $request): RedirectResponse
    {
        $post = new Post([...$request->content(), 'slug' => $request->validated('slug') ?? Post::generateSlug()]);
        $post->changeVisibility($request->visibility(), $request->scheduledAt());
        $post->user_id = $request->user()?->id;
        $post->save();

        return $this->done('お知らせを追加しました。');
    }

    public function edit(Post $post): Response
    {
        Gate::authorize('update', $post);

        return $this->form($post->load('thumbnail'));
    }

    public function update(SavePostRequest $request, Post $post): RedirectResponse
    {
        // URLを空にして保存したときは、今のURLを保つ
        $post->fill([...$request->content(), 'slug' => $request->validated('slug') ?? $post->slug]);
        $post->changeVisibility($request->visibility(), $request->scheduledAt());
        $post->save();

        return $this->done('お知らせを保存しました。');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $post->delete();

        return $this->done('お知らせを削除しました。');
    }

    private function form(?Post $post): Response
    {
        return Inertia::render('admin/posts/Form', [
            'post' => $post ? [
                ...$post->only(['id', 'title', 'slug', 'body']),
                'visibility' => $post->visibility(),
                'scheduled_at' => $post->hasBeenPublished() ? null : $post->published_at?->format(SavePostRequest::DATE_FORMAT),
            ] : null,
            'thumbnail' => $post?->thumbnail?->toPicker(),
            'wasPublished' => $post?->hasBeenPublished() ?? false,
            'minScheduledAt' => now()->addMinute()->format(SavePostRequest::DATE_FORMAT),
            'urlPrefix' => route('news.index').'/',
        ]);
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('admin.posts.index');
    }
}
