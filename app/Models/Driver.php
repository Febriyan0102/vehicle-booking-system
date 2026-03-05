<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name','license_number','license_type',
        'license_expiry','phone','address','region_id','status',
    ];

    protected $casts = ['license_expiry' => 'date'];

    public function region(): BelongsTo  { return $this->belongsTo(Region::class); }
    public function bookings(): HasMany  { return $this->hasMany(Booking::class); }

    public function isLicenseExpired(): bool      { return $this->license_expiry->isPast(); }
    public function isLicenseExpiringSoon(): bool
    {
        return !$this->isLicenseExpired() && $this->license_expiry->diffInDays(now()) <= 30;
    }

    public function getLicenseStatusAttribute(): string
    {
        if ($this->isLicenseExpired())     return '<span class="badge bg-danger">SIM Kadaluarsa</span>';
        if ($this->isLicenseExpiringSoon()) return '<span class="badge bg-warning text-dark">SIM Segera Habis</span>';
        return '<span class="badge bg-success">SIM Aktif</span>';
    }
}