<?php

namespace App\Support;

/**
 * デモの閲覧者を見分ける値。DemoModeミドルウェアが、暗号化したCookieから読み取って設定する。
 */
class DemoVisitor
{
    public const string KEY = 'demo_visitor';

    public static function id(): ?string
    {
        return request()->attributes->get(self::KEY);
    }
}
