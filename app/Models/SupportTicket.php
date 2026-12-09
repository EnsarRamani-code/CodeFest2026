<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
        'user_id', 'subject', 'category', 'message', 'status', 'support_reply', 'replied_by', 'replied_at', 'claimed_by', 'claimed_at',
    ];

    protected $casts = ['replied_at' => 'datetime', 'claimed_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function messages()
    {
        return $this->hasMany(SupportTicketMessage::class)->orderBy('created_at');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }

    public function pins()
    {
        return $this->hasMany(SupportReviewPin::class);
    }
}
