@extends('layouts.public')

@section('title', '制作紹介:カフェの店舗サイトと管理画面')
@section('description', 'お店のスタッフが自分で更新できる、店舗サイトと管理画面の制作例です。登録なしで管理画面を試せます。')

@section('content')
    <main class="mx-auto max-w-5xl px-6 py-12">
        <p class="text-leaf font-bold">制作紹介</p>
        <h1 class="text-wood mt-2 text-3xl font-bold">お店のスタッフが、自分で更新できる店舗サイト</h1>
        <p class="mt-6 max-w-3xl leading-loose">
            カフェの店舗サイトと、お知らせ・メニュー・問い合わせを扱う管理画面を、ひとつにまとめて作りました。専門の知識がなくても、スマートフォンから更新できます。
        </p>
        <p class="border-leaf bg-sage mt-6 max-w-3xl rounded-xl border p-4">
            <strong>「{{ $shop->name }}」は架空の店舗です。</strong>制作例として作ったもので、実際のお店での導入実績ではありません。
        </p>
        @include('public.works.try')

        <section class="mt-16" aria-labelledby="compare">
            <h2 id="compare" class="text-wood text-2xl font-bold">導入前と導入後</h2>
            <p class="mt-3">小さなお店で起こりやすい困りごとを想定し、それを解決するように作りました。</p>
            <ul class="mt-6 grid gap-4">
                @foreach ([
                    ['お知らせの更新を業者に頼んでいる', 'スタッフが管理画面から更新できます。公開する日時の予約もできます。'],
                    ['品切れや価格の変更が、サイトに反映されない', 'メニューをその場で変更できます。品切れは、チェックを入れて保存するだけで表示されます。'],
                    ['問い合わせのメールが埋もれ、対応したか分からない', '一覧で「未対応・対応中・完了」を確認し、そのまま返信できます。'],
                    ['臨時休業を伝えにくい', '休業日を登録すると、トップページの「本日の営業」に反映します。'],
                ] as [$before, $after])
                    <li class="grid overflow-hidden rounded-xl bg-white sm:grid-cols-2">
                        <p class="p-5"><span class="mb-1 block text-sm font-bold">導入前</span>{{ $before }}</p>
                        <p class="bg-sage p-5"><span class="text-leaf mb-1 block text-sm font-bold">導入後</span>{{ $after }}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="mt-16" aria-labelledby="screens">
            <h2 id="screens" class="text-wood text-2xl font-bold">画面の説明</h2>
            <div class="mt-6 grid gap-10 md:grid-cols-2">
                @foreach ([
                    ['home', '店舗サイト', '営業時間、お知らせ、メニュー、写真を、スマートフォンでも見やすく表示します。'],
                    ['contacts', '問い合わせの一覧', '対応の状況が色と文字で分かります。未対応だけに絞り込めます。'],
                    ['reply', '問い合わせへの返信', '内容を見ながら返信を書けます。誰がいつ返信したかが残ります。'],
                    ['post', 'お知らせの編集', '見出しや箇条書きを、ボタンで付けられます。下書きと予約公開に対応しています。'],
                    ['shop', '店舗情報の編集', '住所、営業時間、臨時休業日を変更すると、サイト全体に反映します。管理者だけが変更できます。'],
                ] as [$image, $title, $text])
                    <figure>
                        <img
                            src="/images/works/{{ $image }}.webp" alt="{{ $title }}の画面" width="1280" height="720"
                            loading="lazy" decoding="async" class="border-wood/20 h-auto w-full rounded-xl border"
                        >
                        <figcaption class="mt-3"><strong class="text-wood block text-lg">{{ $title }}</strong>{{ $text }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        <section class="mt-16" aria-labelledby="care">
            <h2 id="care" class="text-wood text-2xl font-bold">力を入れたところ</h2>
            <dl class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ([
                    '表示の速さ' => '公開サイトは必要なものだけを読み込みます。写真は自動で縮小し、軽い形式に変換します。',
                    '個人情報の保護' => '問い合わせは、対応の完了から1年で自動的に削除します。スタッフの権限も2段階に分けています。',
                    '運用のしやすさ' => '月額数百円の一般的なレンタルサーバーで動くように作っています。',
                ] as $title => $text)
                    <div class="rounded-xl bg-white p-5">
                        <dt class="text-wood font-bold">{{ $title }}</dt>
                        <dd class="mt-2">{{ $text }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="mt-16" aria-labelledby="tech">
            <h2 id="tech" class="text-wood text-2xl font-bold">使用技術</h2>
            <dl class="mt-6 grid gap-x-6 gap-y-3 sm:grid-cols-[10rem_1fr]">
                @foreach ([
                    'サーバー側' => 'PHP 8.3、Laravel 13、MySQL',
                    '店舗サイト' => 'Blade、Tailwind CSS',
                    '管理画面' => 'Vue 3、TypeScript、Inertia',
                    '品質の確認' => 'Pest(自動テスト)、PHPStan(静的解析)、GitHub Actions(自動チェック)',
                ] as $title => $text)
                    <dt class="font-bold">{{ $title }}</dt>
                    <dd>{{ $text }}</dd>
                @endforeach
            </dl>
            <p class="mt-6">
                <a href="https://github.com/rintarouchida/cafe-site-cms" rel="noopener" class="inline-block py-1 underline">ソースコードを見る(GitHub)</a>
            </p>
        </section>

        <section class="bg-sage mt-16 rounded-xl p-6 sm:p-8" aria-labelledby="try">
            <h2 id="try" class="text-wood text-2xl font-bold">管理画面を試す</h2>
            <p class="mt-3">登録も入力も要りません。編集した内容はほかの方にも見え、毎日1回、初期状態に戻ります。実在の個人情報は入力しないでください。</p>
            @include('public.works.try')
        </section>
    </main>
@endsection
