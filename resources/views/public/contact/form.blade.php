@extends('layouts.public')

@section('title', "お問い合わせ | {$shop->name}")
@section('description', "{$shop->name}へのお問い合わせ")

@php
    $inputClass = 'mt-2 w-full rounded-xl border border-wood/40 bg-white px-4 py-3 text-base';
    $describedBy = fn (string $name, bool $help = false) => trim(($help ? "{$name}-help " : '').($errors->has($name) ? "{$name}-error" : ''));
@endphp

@section('content')
    <main class="mx-auto max-w-2xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">お問い合わせ</h1>
        <p class="mt-2 text-sm">お急ぎの場合は、お電話(<a href="tel:{{ preg_replace('/[^0-9+]/', '', $shop->phone) }}" class="underline">{{ $shop->phone }}</a>)をご利用ください。</p>

        @if (config('app.demo'))
            <p class="border-leaf bg-sage mt-6 rounded-xl border p-4">
                <strong>デモのため、実在の個人情報は入力しないでください。</strong><br>
                例:お名前「見本 花子」、メールアドレス「hanako@example.com」。送った内容は、あなたのブラウザーからだけ見え、毎日1回消えます。メールは送信されません。
            </p>
        @endif

        @if ($errors->any())
            <p role="alert" class="mt-6 rounded-xl border border-red-700 bg-white p-4 font-bold text-red-700">
                {{ $errors->first('send') ?: '入力内容をご確認ください。' }}
            </p>
        @endif

        <form method="post" action="{{ route('contact.check') }}" novalidate class="mt-8 grid gap-6">
            @csrf
            <x-contact-field name="name" label="お名前" required>
                <input id="name" name="name" type="text" value="{{ old('name', $draft['name'] ?? '') }}" maxlength="50" autocomplete="name" required
                    aria-describedby="{{ $describedBy('name') }}" @error('name') aria-invalid="true" @enderror class="{{ $inputClass }}">
            </x-contact-field>
            <x-contact-field name="email" label="メールアドレス" required>
                <input id="email" name="email" type="email" value="{{ old('email', $draft['email'] ?? '') }}" maxlength="255" autocomplete="email" required
                    aria-describedby="{{ $describedBy('email') }}" @error('email') aria-invalid="true" @enderror class="{{ $inputClass }}">
            </x-contact-field>
            <x-contact-field name="phone" label="電話番号">
                <input id="phone" name="phone" type="tel" value="{{ old('phone', $draft['phone'] ?? '') }}" maxlength="20" autocomplete="tel"
                    aria-describedby="{{ $describedBy('phone') }}" @error('phone') aria-invalid="true" @enderror class="{{ $inputClass }}">
            </x-contact-field>
            <x-contact-field name="body" label="お問い合わせ内容" required help="2,000文字以内でご入力ください。">
                <textarea id="body" name="body" rows="8" maxlength="2000" required
                    aria-describedby="{{ $describedBy('body', true) }}" @error('body') aria-invalid="true" @enderror class="{{ $inputClass }}">{{ old('body', $draft['body'] ?? '') }}</textarea>
            </x-contact-field>

            {{-- 機械による送信を見分けるための、人には見えない欄 --}}
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label for="website">この欄には入力しないでください</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label class="flex items-start gap-3">
                    <input name="privacy" type="checkbox" value="1" @checked(old('privacy', $draft ? '1' : null)) required
                        aria-describedby="{{ $describedBy('privacy') }}" @error('privacy') aria-invalid="true" @enderror class="mt-1 size-5 shrink-0">
                    <span><a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="underline">プライバシーポリシー(新しいタブで開きます)</a>に同意する(必須)</span>
                </label>
                @error('privacy')
                    <p id="privacy-error" class="mt-1 text-sm font-bold text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-wood justify-self-center rounded-full px-10 py-3 font-bold text-white">確認画面へ進む</button>
        </form>
    </main>
@endsection
