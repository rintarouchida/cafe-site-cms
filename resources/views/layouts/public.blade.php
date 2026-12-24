<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title')</title>
        <meta name="description" content="@yield('description')">
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite('resources/css/public.css')
    </head>
    <body class="bg-cream text-ink font-sans antialiased">
        @yield('content')
    </body>
</html>
