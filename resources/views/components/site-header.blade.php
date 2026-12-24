@props(['shop'])

<header class="border-wood/20 border-b bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-6 py-4">
        <a href="{{ route('home') }}" class="text-wood text-lg font-bold">{{ $shop->name }}</a>
        <nav aria-label="サイト内のページ">
            <ul class="flex flex-wrap gap-x-5 gap-y-1 text-sm">
                @foreach (['news.index' => 'お知らせ', 'menu' => 'メニュー', 'gallery' => 'ギャラリー', 'shop' => '店舗情報', 'contact.create' => 'お問い合わせ'] as $route => $label)
                    <li>
                        <a
                            href="{{ route($route) }}"
                            class="block py-1 hover:underline aria-[current=page]:font-bold"
                            @if (request()->routeIs($route)) aria-current="page" @endif
                        >{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
