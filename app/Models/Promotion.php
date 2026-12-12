<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    protected $table = 'promotions';

    protected $fillable = [
        'name',
        'discount_percent',
        'end_date',
    ];

    protected $casts = [
        'end_date' => 'date',
    ];

    public function promotionItems(): HasMany
    {
        return $this->hasMany(PromotionItem::class);
    }
}