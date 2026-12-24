@props(['shop'])

<header class="border-wood/20 border-b bg-white">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 pt-4 pb-2 sm:px-6 sm:pb-4">
        <a href="{{ route('home') }}" class="text-wood text-lg font-bold">{{ $shop->name }}</a>
        <nav aria-label="サイト内のページ" class="w-full sm:w-auto">
            <ul class="flex flex-wrap justify-between gap-x-2 text-[0.8125rem] sm:gap-x-5 sm:text-sm">
                @foreach (['news.index' => 'お知らせ', 'menu' => 'メニュー', 'gallery' => 'ギャラリー', 'shop' => '店舗情報', 'contact.create' => 'お問い合わせ'] as $route => $label)
                    <li>
                        <a
                            href="{{ route($route) }}"
                            class="hover:border-leaf aria-[current=page]:border-leaf aria-[current=page]:text-leaf block border-b-2 border-transparent py-2"
                            @if (request()->routeIs($route)) aria-current="page" @endif
                        >{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
