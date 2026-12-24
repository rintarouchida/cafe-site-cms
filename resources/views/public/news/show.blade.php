@extends('layouts.public')

@section('title', "{$post->title} | {$shop->name}")
@section('description', $post->excerpt())

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12">
        <article>
            <x-post-date :post="$post" class="text-sm" />
            <h1 class="text-wood mt-2 text-2xl font-bold break-words">{{ $post->title }}</h1>
            @if ($post->thumbnail)
                <x-photo :media="$post->thumbnail" :lazy="false" sizes="(min-width: 768px) 720px, 100vw" class="mt-6 h-auto w-full rounded-2xl" />
            @endif
            {{-- 保存時に PostBodySanitizer で無害化した本文だけを、HTMLとして出す --}}
            <div class="post-body mt-8">{!! $post->body !!}</div>
        </article>
        <a href="{{ route('news.index') }}" class="mt-12 inline-block py-1 text-sm underline">お知らせの一覧へ戻る</a>
    </main>
@endsection
