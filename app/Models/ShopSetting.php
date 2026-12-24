<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * 店舗情報。常に1行だけ持つ。
 *
 * @property int $id
 * @property string $name
 * @property string|null $introduction
 * @property string $address
 * @property string $phone
 * @property string $notification_email
 */
#[Fillable(['name', 'introduction', 'address', 'phone', 'notification_email'])]
class ShopSetting extends Model
{
    public static function current(): self
    {
        return self::query()->firstOrFail();
    }

    /**
     * お客様へのメールの末尾に付ける署名。
     */
    public function mailSignature(): string
    {
        return "--\n{$this->name}\n{$this->address}\n電話 {$this->phone}";
    }
}
