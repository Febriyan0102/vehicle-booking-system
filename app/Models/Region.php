<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = ['name', 'type', 'location', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function vehicles(): HasMany { return $this->hasMany(Vehicle::class); }
    public function drivers(): HasMany  { return $this->hasMany(Driver::class); }
    public function users(): HasMany    { return $this->hasMany(User::class); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'head_office'   => 'Kantor Pusat',
            'branch_office' => 'Kantor Cabang',
            'mine_site'     => 'Lokasi Tambang',
            default         => ucfirst($this->type),
        };
    }
}