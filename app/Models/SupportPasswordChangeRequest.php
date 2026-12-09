<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportPasswordChangeRequest extends Model
{
    protected $fillable = ['support_ticket_id', 'support_agent_id', 'target_user_id', 'status', 'responded_at'];

    protected $casts = ['responded_at' => 'datetime'];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }

    public function supportAgent()
    {
        return $this->belongsTo(User::class, 'support_agent_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }
}
