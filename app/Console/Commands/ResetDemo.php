<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * デモのデータを初期状態に戻す。サーバーのcronから1日1回実行する。
 */
class ResetDemo extends Command
{
    /** 参照しているものから順に消す */
    private const array TABLES = [
        'contact_replies', 'contacts', 'posts', 'gallery_photos', 'menu_items', 'menu_categories', 'media',
        'special_closures', 'business_hours', 'shop_settings', 'password_reset_tokens', 'users',
    ];

    protected $signature = 'demo:reset';

    protected $description = 'デモのデータを初期状態に戻す(DEMO_MODE=true のときだけ動く)';

    public function handle(): int
    {
        if (config('app.demo') !== true) {
            $this->error('DEMO_MODE が有効でないため、何もしませんでした。');

            return self::FAILURE;
        }

        // 途中で失敗したら元に戻す。閲覧中の人に、空の画面も見せない
        DB::transaction(function () {
            foreach (self::TABLES as $table) {
                DB::table($table)->delete();
            }

            $this->callSilently('db:seed', ['--force' => true]);
        });

        // 確認画面の途中でやめた人の入力内容が、期限切れのセッションに残り続けないようにする
        Session::getHandler()->gc((int) config('session.lifetime') * 60);

        $this->info('デモのデータを初期状態に戻しました。');

        return self::SUCCESS;
    }
}
