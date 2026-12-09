<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmailContract
{
    use HasApiTokens, HasFactory, Notifiable, MustVerifyEmail;

    protected $fillable = ['name', 'email', 'password', 'location', 'location_tracking_enabled'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_support_agent' => 'boolean',
        'is_work_admin' => 'boolean',
        'email_two_factor_enabled' => 'boolean',
        'location_tracking_enabled' => 'boolean',
        'is_superadmin' => 'boolean',
        'credit_balance' => 'integer',
    ];

    public function hasAdminAccess(): bool
    {
        return $this->is_admin || $this->is_superadmin;
    }

    public function hasSupportAccess(): bool
    {
        return $this->is_support_agent || $this->is_superadmin;
    }

    public function hasWorkAdminAccess(): bool
    {
        return $this->is_work_admin || $this->is_superadmin;
    }
}
