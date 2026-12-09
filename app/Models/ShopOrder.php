<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopOrder extends Model
{
    protected $fillable = ['user_id', 'shop_item_id', 'credits_spent', 'euro_value', 'status', 'reviewed_by', 'reviewed_at'];

    protected $casts = ['euro_value' => 'decimal:2', 'reviewed_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(ShopItem::class, 'shop_item_id');
    }
}
