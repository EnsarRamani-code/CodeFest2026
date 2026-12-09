<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['title', 'description', 'category', 'status', 'address', 'latitude', 'longitude', 'reported_by', 'priority', 'image_path', 'user_id', 'review_status', 'reviewed_by', 'reviewed_at', 'moderation_note'];

    protected $casts = ['latitude' => 'float', 'longitude' => 'float', 'reviewed_at' => 'datetime'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function statusHistory()
    {
        return $this->hasMany(ReportStatusHistory::class)->orderBy('created_at');
    }

    public function workUpdates()
    {
        return $this->hasMany(WorkStatusUpdate::class);
    }

    public function resolutionClaims()
    {
        return $this->hasMany(ResolutionClaim::class);
    }

    public function photoUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return str_starts_with($this->image_path, 'https://') || str_starts_with($this->image_path, 'http://')
            ? $this->image_path
            : asset('storage/'.ltrim($this->image_path, '/'));
    }
}
