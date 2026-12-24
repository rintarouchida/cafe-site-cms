<?php

namespace App\Models;

use App\Policies\ContentPolicy;
use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $menu_category_id
 * @property string $name
 * @property int $price 税込、円
 * @property string|null $description
 * @property int|null $image_id
 * @property bool $is_sold_out
 * @property int $sort_order
 */
#[Fillable(['menu_category_id', 'name', 'price', 'description', 'image_id', 'is_sold_out', 'sort_order'])]
#[UsePolicy(ContentPolicy::class)]
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<MenuCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_sold_out' => 'boolean'];
    }
}
