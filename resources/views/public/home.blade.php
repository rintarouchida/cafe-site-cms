@extends('layouts.public')

@section('title', $shop->name)
@section('description', $shop->introduction ? Str::limit(Str::squish($shop->introduction), 100) : "{$shop->name}の店舗サイト")

@section('content')
    <main class="mx-auto max-w-5xl px-6 py-12">
        <div class="text-center">
            <h1 class="text-wood text-3xl font-bold">{{ $shop->name }}</h1>
            @if ($shop->introduction)
                <p class="mx-auto mt-6 max-w-2xl leading-relaxed whitespace-pre-line">{{ $shop->introduction }}</p>
            @endif
        </div>

        <section class="mx-auto mt-10 max-w-md rounded-2xl bg-white p-8 text-center">
            <h2 class="text-sm">本日の営業</h2>
            <p class="mt-2 text-2xl font-bold">{{ $todayHours }}</p>
            <a href="{{ route('shop') }}" class="mt-4 inline-block py-1 text-sm underline">営業時間と店舗情報</a>
        </section>

        @if ($photos->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-wood text-xl font-bold">ギャラリー</h2>
                <ul class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                    @foreach ($photos as $photo)
                        <li>
                            <x-photo :media="$photo->media" sizes="(min-width: 768px) 230px, 50vw" class="aspect-square w-full rounded-2xl object-cover" />
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('gallery') }}" class="mt-4 inline-block py-1 text-sm underline">写真をもっと見る</a>
            </section>
        @endif

        @if ($posts->isNotEmpty())
            <section class="mt-14">
                <h2 class="text-wood text-xl font-bold">お知らせ</h2>
                <ul class="divide-wood/20 mt-4 divide-y rounded-2xl bg-white px-6">
                    @foreach ($posts as $post)
                        <li>
                            <a href="{{ route('news.show', $post->slug) }}" class="block py-4 hover:underline">
                                <x-post-date :post="$post" class="block text-sm" />
                                <span class="break-words">{{ $post->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('news.index') }}" class="mt-4 inline-block py-1 text-sm underline">お知らせをすべて見る</a>
            </section>
        @endif
    </main>
@endsection
