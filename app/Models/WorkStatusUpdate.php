<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkStatusUpdate extends Model
{
    protected $fillable = [
        'report_id', 'submitted_by', 'status', 'image_path', 'review_status',
        'reviewed_by', 'reviewed_at', 'review_note',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function photoUrl(): ?string
    {
        return $this->image_path
            ? asset('storage/'.ltrim($this->image_path, '/'))
            : null;
    }
}
