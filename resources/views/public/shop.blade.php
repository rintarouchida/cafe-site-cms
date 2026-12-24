@extends('layouts.public')

@section('title', "店舗情報 | {$shop->name}")
@section('description', "{$shop->name}の住所、電話番号、営業時間")

@section('content')
    <main class="mx-auto max-w-3xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">店舗情報</h1>

        <dl class="mt-8 grid gap-4 rounded-2xl bg-white p-6">
            <div>
                <dt class="text-sm">店名</dt>
                <dd class="font-bold">{{ $shop->name }}</dd>
            </div>
            <div>
                <dt class="text-sm">住所</dt>
                <dd class="break-words">{{ $shop->address }}</dd>
            </div>
            <div>
                <dt class="text-sm">電話番号</dt>
                <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $shop->phone) }}" class="underline">{{ $shop->phone }}</a></dd>
            </div>
        </dl>

        <section class="mt-10">
            <h2 class="text-wood text-xl font-bold">営業時間</h2>
            <table class="mt-4 w-full rounded-2xl bg-white text-left">
                <caption class="sr-only">曜日ごとの営業時間</caption>
                <tbody>
                    @foreach ($hours as $hour)
                        <tr class="border-cream border-b last:border-0">
                            <th scope="row" class="px-6 py-3 font-normal">{{ ['日', '月', '火', '水', '木', '金', '土'][$hour->weekday] }}曜日</th>
                            <td class="px-6 py-3">{{ $hour->label() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        @if ($closures->isNotEmpty())
            <section class="mt-10">
                <h2 class="text-wood text-xl font-bold">臨時休業日</h2>
                <ul class="mt-4 grid gap-2 rounded-2xl bg-white p-6">
                    @foreach ($closures as $closure)
                        <li>{{ $closure->date->isoFormat('YYYY年M月D日(ddd)') }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </main>
@endsection
