<?php

namespace App\Console\Commands;

use App\Models\Contact;
use Illuminate\Console\Command;

/**
 * サーバーのcronから1日1回実行する。
 */
class PruneContacts extends Command
{
    protected $signature = 'contacts:prune';

    protected $description = '対応の完了から1年を過ぎた問い合わせを削除する';

    public function handle(): int
    {
        // 未対応と対応中は completed_at が空のため、対象にならない
        $count = Contact::query()->where('completed_at', '<', now()->subYearNoOverflow())->delete();

        $this->info("{$count}件の問い合わせを削除しました。");

        return self::SUCCESS;
    }
}
