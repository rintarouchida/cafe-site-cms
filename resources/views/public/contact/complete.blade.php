@extends('layouts.public')

@section('title', "お問い合わせを受け付けました | {$shop->name}")
@section('description', 'お問い合わせの受付完了')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <main class="mx-auto max-w-2xl px-6 py-12 text-center">
        <h1 class="text-wood text-2xl font-bold">お問い合わせを受け付けました</h1>
        @if (config('app.demo'))
            <p class="mt-6 text-left">
                デモのため、メールは送信していません。送った内容は、管理画面の「問い合わせ」で確認できます(あなたのブラウザーからだけ見えます)。
            </p>
            <a href="{{ route('login') }}" class="bg-wood mt-8 inline-block rounded-full px-8 py-3 font-bold text-white">管理画面を試す</a><br>
        @else
            <p class="mt-6 text-left">
                ありがとうございます。内容を確認し、担当者からご連絡いたします。
                受付のお知らせを、ご入力のメールアドレスへ自動でお送りしています。届かない場合は、迷惑メールのフォルダーをご確認いただくか、お電話({{ $shop->phone }})でお問い合わせください。
            </p>
        @endif
        <a href="{{ route('home') }}" class="mt-10 inline-block py-1 underline">トップへ戻る</a>
    </main>
@endsection
