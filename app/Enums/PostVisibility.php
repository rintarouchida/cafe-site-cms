<?php

namespace App\Enums;

/**
 * 管理画面での公開の状態。「予約中」は、公開日時が未来の published を指す(DBには保存しない)。
 */
enum PostVisibility: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';
}
