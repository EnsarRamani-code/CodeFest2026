<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditTransaction extends Model
{
    protected $fillable = ['user_id', 'amount', 'balance_after', 'source_type', 'source_id', 'description'];
}
