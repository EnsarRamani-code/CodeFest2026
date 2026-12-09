<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['report_id', 'status', 'created_at'];

    protected $casts = ['created_at' => 'datetime'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
