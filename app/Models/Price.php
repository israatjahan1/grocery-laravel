<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Price extends Model
{
    protected $fillable = ['product_id', 'supermarket_id', 'regular_price', 'offer_price'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supermarket(): BelongsTo
    {
        return $this->belongsTo(Supermarket::class);
    }
}
