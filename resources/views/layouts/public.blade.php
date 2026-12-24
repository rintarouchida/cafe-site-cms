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
        <x-site-header :shop="$shop" />
        @yield('content')
        <x-site-footer :shop="$shop" />
    </body>
</html>
