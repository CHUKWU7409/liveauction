<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Listing extends Model
{
   protected $fillable = [
    'city_id', 'category_id', 'title', 'description', 'condition_grade',
    'serial_number', 'sale_type', 'seller_amount', 'buy_now_amount',
    'platform_fee', 'auction_hours',
];

public function seller(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}

public function city(): BelongsTo
{
    return $this->belongsTo(City::class);
}

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}


}
