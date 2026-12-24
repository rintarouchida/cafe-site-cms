@extends('layouts.public')

@section('title', "お知らせ | {$shop->name}")
@section('description', "{$shop->name}からのお知らせ")

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">お知らせ</h1>

        @if ($posts->isEmpty())
            <p class="mt-10">お知らせはまだありません。</p>
        @else
            <ul class="mt-8 grid gap-4">
                @foreach ($posts as $post)
                    <li>
                        <a href="{{ route('news.show', $post->slug) }}" class="flex items-center gap-4 rounded-2xl bg-white p-4 hover:underline">
                            @if ($post->thumbnail)
                                <x-photo :media="$post->thumbnail" sizes="80px" class="size-20 shrink-0 rounded-xl object-cover" />
                            @endif
                            <span class="min-w-0">
                                <x-post-date :post="$post" class="block text-sm" />
                                <span class="mt-1 block font-bold break-words">{{ $post->title }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            @if ($posts->hasPages())
                <nav aria-label="ページの切り替え" class="mt-8 flex items-center justify-center gap-6 text-sm">
                    @if ($posts->previousPageUrl())
                        <a href="{{ $posts->previousPageUrl() }}" rel="prev" class="rounded-full border px-4 py-2">新しいお知らせ</a>
                    @endif
                    <span>{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>
                    @if ($posts->nextPageUrl())
                        <a href="{{ $posts->nextPageUrl() }}" rel="next" class="rounded-full border px-4 py-2">前のお知らせ</a>
                    @endif
                </nav>
            @endif
        @endif
    </main>
@endsection
