<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name','email','password','role',
        'approver_level','region_id','phone','is_active',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'password'   => 'hashed',
            'is_active'  => 'boolean',
        ];
    }

    public function region(): BelongsTo        { return $this->belongsTo(Region::class); }
    public function bookings(): HasMany         { return $this->hasMany(Booking::class); }
    public function bookingsAsApp1(): HasMany   { return $this->hasMany(Booking::class, 'approver1_id'); }
    public function bookingsAsApp2(): HasMany   { return $this->hasMany(Booking::class, 'approver2_id'); }
    public function activityLogs(): HasMany     { return $this->hasMany(ActivityLog::class); }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isApprover(): bool { return $this->role === 'approver'; }

    public function pendingApprovals(): int
    {
        if (!$this->isApprover()) return 0;
        return $this->approver_level === 1
            ? $this->bookingsAsApp1()->where('status', 'waiting_approval_1')->count()
            : $this->bookingsAsApp2()->where('status', 'waiting_approval_2')->count();
    }
}