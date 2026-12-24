@extends('layouts.public')

@section('title', "お問い合わせ内容の確認 | {$shop->name}")
@section('description', 'お問い合わせ内容の確認')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <main class="mx-auto max-w-2xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">お問い合わせ内容の確認</h1>
        <p class="mt-2">まだ送信は終わっていません。内容をご確認のうえ、「送信する」を押してください。</p>

        @error('send')
            <p role="alert" class="mt-6 rounded-xl border border-red-700 bg-white p-4 font-bold text-red-700">{{ $message }}</p>
        @enderror

        <dl class="mt-8 grid gap-5 rounded-2xl bg-white p-6">
            @foreach (['name' => 'お名前', 'email' => 'メールアドレス', 'phone' => '電話番号', 'body' => 'お問い合わせ内容'] as $key => $label)
                <div>
                    <dt class="text-sm">{{ $label }}</dt>
                    <dd class="mt-1 break-words whitespace-pre-line">{{ $draft[$key] ?? '(入力なし)' }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact.create') }}" class="border-wood rounded-full border bg-white px-8 py-3">修正する</a>
            <form method="post" action="{{ route('contact.store') }}">
                @csrf
                <input type="hidden" name="submission_token" value="{{ $draft['submission_token'] }}">
                <button type="submit" class="border-wood bg-wood rounded-full border px-10 py-3 font-bold text-white">送信する</button>
            </form>
        </div>
    </main>
@endsection
