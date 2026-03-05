<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'license_plate','brand','model','year','type','ownership',
        'region_id','capacity','fuel_type','current_km',
        'last_service_date','last_service_km','service_interval_km',
        'status','notes',
    ];

    protected $casts = ['last_service_date' => 'date'];

    public function region(): BelongsTo   { return $this->belongsTo(Region::class); }
    public function bookings(): HasMany   { return $this->hasMany(Booking::class); }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->brand} {$this->model} ({$this->license_plate})";
    }

    public function getKmToServiceAttribute(): float
    {
        if (!$this->last_service_km) return 0;
        return max(0, ($this->last_service_km + $this->service_interval_km) - $this->current_km);
    }

    public function needsService(): bool
    {
        return $this->km_to_service <= 0;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'available'   => '<span class="badge bg-success">Tersedia</span>',
            'in_use'      => '<span class="badge bg-primary">Digunakan</span>',
            'maintenance' => '<span class="badge bg-warning text-dark">Maintenance</span>',
            default       => '<span class="badge bg-secondary">Tidak Aktif</span>',
        };
    }
}