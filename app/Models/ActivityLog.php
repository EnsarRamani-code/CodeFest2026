<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_user_id', 'event', 'subject_type', 'subject_id', 'changes', 'geo_location', 'ip_address', 'user_agent', 'created_at',
    ];

    protected $casts = ['changes' => 'array', 'created_at' => 'datetime'];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
