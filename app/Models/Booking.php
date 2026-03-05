<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_code','user_id','vehicle_id','driver_id',
        'approver1_id','approver2_id','region_id',
        'destination','purpose','departure_datetime','return_datetime',
        'passenger_count','status',
        'approver1_notes','approver2_notes','rejection_reason',
        'approved1_at','approved2_at',
        'start_km','end_km','fuel_used','fuel_cost',
    ];

    protected $casts = [
        'departure_datetime' => 'datetime',
        'return_datetime'    => 'datetime',
        'approved1_at'       => 'datetime',
        'approved2_at'       => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Booking $b) {
            if (empty($b->booking_code)) {
                $count = Booking::withTrashed()->whereDate('created_at', today())->count() + 1;
                $b->booking_code = 'BK-' . now()->format('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
    public function vehicle(): BelongsTo   { return $this->belongsTo(Vehicle::class); }
    public function driver(): BelongsTo    { return $this->belongsTo(Driver::class); }
    public function approver1(): BelongsTo { return $this->belongsTo(User::class, 'approver1_id'); }
    public function approver2(): BelongsTo { return $this->belongsTo(User::class, 'approver2_id'); }
    public function region(): BelongsTo    { return $this->belongsTo(Region::class); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'waiting_approval_1' => '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Approval 1</span>',
            'waiting_approval_2' => '<span class="badge bg-info text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Approval 2</span>',
            'approved'           => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Disetujui</span>',
            'rejected'           => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Ditolak</span>',
            'in_progress'        => '<span class="badge bg-primary"><i class="bi bi-truck me-1"></i>Dalam Perjalanan</span>',
            'completed'          => '<span class="badge bg-secondary"><i class="bi bi-check-all me-1"></i>Selesai</span>',
            'cancelled'          => '<span class="badge bg-dark"><i class="bi bi-slash-circle me-1"></i>Dibatalkan</span>',
            default              => '<span class="badge bg-light text-dark">' . $this->status . '</span>',
        };
    }

    public function canBeActedOn(User $user): bool
    {
        if ($user->approver_level === 1 && $this->approver1_id === $user->id && $this->status === 'waiting_approval_1') return true;
        if ($user->approver_level === 2 && $this->approver2_id === $user->id && $this->status === 'waiting_approval_2') return true;
        return false;
    }
}