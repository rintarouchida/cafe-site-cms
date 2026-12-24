@extends('layouts.public')

@section('title', $shop->name)
@section('description', "{$shop->name}の店舗サイト")

@section('content')
    {{-- 1週目の仮のページ。残りは2週目に作る --}}
    <main class="mx-auto max-w-2xl px-6 py-16 text-center">
        <h1 class="text-wood text-3xl font-bold">{{ $shop->name }}</h1>
        <section class="mt-10 rounded-2xl bg-white p-8">
            <h2 class="text-sm">本日の営業</h2>
            <p class="mt-2 text-2xl font-bold">{{ $todayHours }}</p>
        </section>
    </main>
@endsection
