@extends('layouts.public')

@section('title', $shop->name)
@section('description', $shop->introduction ? Str::limit(Str::squish($shop->introduction), 100) : "{$shop->name}の店舗サイト")

@section('content')
    @php
        // 先頭の1枚を大きく、残りをギャラリーの欄に出す
        $mainPhoto = $photos->first();
        $otherPhotos = $photos->skip(1);
    @endphp

    <main class="mx-auto max-w-5xl px-6 py-8 md:py-14">
        <div @class(['grid items-center gap-8', 'md:grid-cols-2 md:gap-12' => $mainPhoto, 'mx-auto max-w-2xl' => ! $mainPhoto])>
            @if ($mainPhoto)
                <x-photo
                    :media="$mainPhoto->media"
                    :lazy="false"
                    sizes="(min-width: 1024px) 620px, (min-width: 768px) 60vw, calc(100vw - 48px)"
                    fetchpriority="high"
                    class="aspect-[4/3] w-full rounded-3xl object-cover md:order-last md:aspect-square"
                />
            @endif
            <div>
                <h1 class="text-wood text-3xl font-bold md:text-4xl">{{ $shop->name }}</h1>
                @if ($shop->introduction)
                    <p class="mt-5 leading-loose whitespace-pre-line">{{ $shop->introduction }}</p>
                @endif
                <section class="bg-sage mt-8 rounded-2xl p-6">
                    <h2 class="text-leaf text-sm font-bold">本日の営業</h2>
                    <p class="mt-1 text-2xl font-bold">{{ $todayHours }}</p>
                    <a href="{{ route('shop') }}" class="mt-2 inline-block py-1 text-sm underline">営業時間と店舗情報</a>
                </section>
            </div>
        </div>

        @if ($mainPhoto)
            <section class="mt-16">
                <h2 class="text-wood text-xl font-bold">ギャラリー</h2>
                @if ($otherPhotos->isNotEmpty())
                    <ul class="mt-4 grid grid-cols-3 gap-3 md:gap-5">
                        @foreach ($otherPhotos as $photo)
                            <li>
                                <x-photo :media="$photo->media" sizes="(min-width: 1024px) 312px, 33vw" class="aspect-square w-full rounded-2xl object-cover" />
                            </li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('gallery') }}" class="mt-4 inline-block py-1 text-sm underline">写真をもっと見る</a>
            </section>
        @endif

        @if ($posts->isNotEmpty())
            <section class="mt-16">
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
