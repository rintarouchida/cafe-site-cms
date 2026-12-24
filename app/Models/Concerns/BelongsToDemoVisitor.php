<?php

namespace App\Models\Concerns;

use App\Support\DemoVisitor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * デモでは、初期データ(demo_visitorが空)と本人が作ったものだけを扱えるようにする。
 * 一覧、詳細、件数、更新、削除のすべてに効くよう、モデルの共通の条件にする。
 */
trait BelongsToDemoVisitor
{
    protected static function bootBelongsToDemoVisitor(): void
    {
        static::addGlobalScope('demo_visitor', function (Builder $query) {
            if (! config('app.demo')) {
                return;
            }

            $column = $query->qualifyColumn('demo_visitor');
            $query->where(fn (Builder $query) => $query->whereNull($column)
                ->when(DemoVisitor::id(), fn (Builder $query, string $id) => $query->orWhere($column, $id)));
        });

        static::creating(function (Model $model) {
            if (config('app.demo')) {
                $model->setAttribute('demo_visitor', DemoVisitor::id());
            }
        });
    }
}
