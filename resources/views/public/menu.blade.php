@extends('layouts.public')

@section('title', "メニュー | {$shop->name}")
@section('description', "{$shop->name}のメニューと価格")

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">メニュー</h1>
        <p class="mt-2 text-sm">価格はすべて税込です。</p>

        @forelse ($categories as $category)
            <section class="mt-10">
                <h2 class="text-wood border-wood/20 border-b pb-2 text-xl font-bold">{{ $category->name }}</h2>
                <ul class="mt-4 grid gap-4">
                    @foreach ($category->items as $item)
                        <li class="flex gap-4 rounded-2xl bg-white p-4">
                            @if ($item->image)
                                <x-photo :media="$item->image" sizes="96px" class="size-24 shrink-0 rounded-xl object-cover" />
                            @endif
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold break-words">{{ $item->name }}</h3>
                                <p class="mt-1">
                                    {{ number_format($item->price) }}円<span class="text-sm">(税込)</span>
                                    @if ($item->is_sold_out)
                                        <strong class="bg-ink ml-2 inline-block rounded-full px-3 py-0.5 text-sm text-white">品切れ</strong>
                                    @endif
                                </p>
                                @if ($item->description)
                                    <p class="mt-1 text-sm break-words whitespace-pre-line">{{ $item->description }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="mt-10">ただいま準備中です。</p>
        @endforelse
    </main>
@endsection
