<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title')</title>
        <meta name="description" content="@yield('description')">
        @stack('meta')
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite('resources/css/public.css')
        @stack('scripts')
    </head>
    <body class="bg-cream text-ink font-sans antialiased">
        @if (config('app.demo'))
            <p class="bg-leaf px-4 py-2 text-center text-sm text-white">
                架空の店舗のデモサイトです。内容は毎日、初期状態に戻ります。
                <a href="{{ route('login') }}" class="inline-block py-1 font-bold underline">管理画面を試す</a>
                @unless (request()->routeIs('works'))
                    <a href="{{ route('works') }}" class="ml-2 inline-block py-1 font-bold underline">制作紹介</a>
                @endunless
            </p>
        @endif
        <x-site-header :shop="$shop" />
        @yield('content')
        <x-site-footer :shop="$shop" />
    </body>
</html>
