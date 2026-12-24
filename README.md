# カフェの店舗サイト + 簡易CMS + 問い合わせ管理

[![CI](https://github.com/rintarouchida/cafe-site-cms/actions/workflows/ci.yml/badge.svg)](https://github.com/rintarouchida/cafe-site-cms/actions/workflows/ci.yml)

架空のカフェ「サンプル珈琲店」を題材にしたポートフォリオです。
要件は [docs/requirements.md](docs/requirements.md)、作業の状況は [docs/tasks](docs/tasks)、表示速度の記録は [docs/lighthouse.md](docs/lighthouse.md) にあります。

## できること

| 画面 | 内容 |
|---|---|
| 公開サイト | トップ(本日の営業)、お知らせ、メニュー(品切れ表示)、ギャラリー(拡大表示)、店舗情報、お問い合わせ(自動返信つき)、プライバシーポリシー |
| 管理画面(スタッフ、管理者) | ダッシュボード、問い合わせの確認と返信、お知らせ(予約公開つき)、メニュー、ギャラリー、画像の編集 |
| 管理画面(管理者だけ) | 店舗情報、営業時間、臨時休業日、スタッフの編集、問い合わせの削除 |

## 必要なもの

- Docker Desktop(PHP、Composer、Node.jsを別途入れる必要はありません)

## 環境構築

プロジェクトのフォルダーで、上から順に実行します。初回はイメージの作成に時間がかかります。

```bash
cp .env.example .env

docker run --rm -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer \
  -v "$PWD":/app -w /app laravelsail/php83-composer:latest \
  composer install --ignore-platform-req='ext-*'

./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm ci
./vendor/bin/sail npm run build
```

| 画面                  | URL                         |
| --------------------- | --------------------------- |
| 公開サイト            | http://localhost:8080       |
| 管理画面              | http://localhost:8080/admin |
| 届いたメール(Mailpit) | http://localhost:8025       |

ポートが他と重なる場合は、`.env` の `APP_PORT`、`VITE_PORT`、`FORWARD_*` を変えます。`APP_PORT` を変えたら `APP_URL` も合わせます。

## 確認用のアカウント

ローカル専用です。パスワードはどちらも `password` です。

| 権限     | メールアドレス    |
| -------- | ----------------- |
| 管理者   | admin@example.com |
| スタッフ | staff@example.com |

## よく使うコマンド

```bash
./vendor/bin/sail npm run dev                      # 画面の変更をすぐ反映する
./vendor/bin/sail artisan test                     # 自動テスト
./vendor/bin/sail composer types:check             # PHPの静的解析
./vendor/bin/sail npm run types:check              # 画面側の型チェック
./vendor/bin/sail artisan migrate:fresh --seed     # データを消して初期状態に戻す
./vendor/bin/sail artisan contacts:prune           # 完了から1年を過ぎた問い合わせを削除する
./vendor/bin/sail down                             # 停止(データは残る)
```

## 問い合わせの自動削除

個人情報を持ち続けないよう、対応の完了から1年を過ぎた問い合わせを、返信の履歴とともに `contacts:prune` で削除します。
公開するときは、サーバーのcronで1日1回実行します。ローカルでは自動実行されません。

## デモモード

`.env` に `DEMO_MODE=true` を書くと、一般公開用のデモになります。

- 「管理者として試す」「スタッフとして試す」のボタンだけで管理画面に入れます。パスワードでのログインと再設定は止まります。
- メールは送りません。画像の登録と削除、スタッフの変更はできません。お知らせ本文のリンクは外れます。
- 問い合わせは、見本と本人が送った分だけが見えます。
- `php artisan demo:reset` で初期データに戻します。サーバーのcronで1日1回実行します。

`demo:reset` は、登録したデータをすべて消して初期データを入れ直します。`DEMO_MODE=true` でなければ何もしません。**実際の店舗で使う環境では `DEMO_MODE=true` にしないでください。**

## 自動チェック(CI)

`main` へのpushとプルリクエストのたびに、GitHub Actionsで次を実行します。

- 品質チェック:Pint、PHPStan、画面側の書式とリント、型チェック
- テスト:PHP 8.3と8.4、MySQL 8.4。`app` のカバレッジが90%を下回ると失敗

同じテストは、手元でも実行できます。

```bash
./vendor/bin/sail php vendor/bin/pest --coverage --min=90
```
