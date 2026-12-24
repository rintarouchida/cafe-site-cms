<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\SpecialClosureFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * 臨時休業日。
 *
 * @property int $id
 * @property CarbonImmutable $date
 * @property string|null $reason
 */
#[Fillable(['date', 'reason'])]
class SpecialClosure extends Model
{
    /** @use HasFactory<SpecialClosureFactory> */
    use HasFactory;

    /**
     * 今日以降の臨時休業日を、近い順に並べる。
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('date', '>=', today()->toDateString())->orderBy('date');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
        ];
    }
}
