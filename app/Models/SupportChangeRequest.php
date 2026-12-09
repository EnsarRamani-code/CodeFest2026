<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportChangeRequest extends Model
{
    protected $fillable = [
        'support_agent_id', 'target_user_id', 'field', 'old_value', 'new_value', 'status',
        'owner_responded_at', 'reviewed_by', 'reviewed_at', 'review_note',
    ];

    protected $casts = ['owner_responded_at' => 'datetime', 'reviewed_at' => 'datetime'];

    public function supportAgent()
    {
        return $this->belongsTo(User::class, 'support_agent_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
