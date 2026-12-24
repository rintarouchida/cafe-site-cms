<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\SpecialClosureFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
        ];
    }
}
