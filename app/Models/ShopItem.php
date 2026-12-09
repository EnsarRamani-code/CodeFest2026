<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopItem extends Model
{
    protected $fillable = ['name', 'description', 'price_credits', 'available', 'store_name', 'image_url', 'product_url'];

    protected $casts = ['available' => 'boolean'];
}
