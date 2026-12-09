<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportReviewPin extends Model
{
    protected $fillable = ['support_ticket_id', 'activity_log_id', 'reviewer_id'];

    public function activityLog()
    {
        return $this->belongsTo(ActivityLog::class);
    }
}
