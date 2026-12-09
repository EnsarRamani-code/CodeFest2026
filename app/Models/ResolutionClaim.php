<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResolutionClaim extends Model
{
    protected $fillable = ['report_id', 'user_id', 'photo_path', 'status', 'description', 'reviewed_by', 'reviewed_at', 'moderation_note'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
