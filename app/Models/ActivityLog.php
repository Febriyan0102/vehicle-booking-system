<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps  = false;
    const UPDATED_AT    = null;
    const CREATED_AT    = 'created_at';

    protected $fillable = [
        'user_id','action','model_type','model_id',
        'old_values','new_values','ip_address','user_agent','description',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn($m) => $m->created_at = now());
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getActionBadgeAttribute(): string
    {
        $color = match(true) {
            str_contains($this->action, 'create')  => 'success',
            str_contains($this->action, 'delete')  => 'danger',
            str_contains($this->action, 'reject')  => 'warning text-dark',
            str_contains($this->action, 'approve') => 'info text-dark',
            str_contains($this->action, 'update')  => 'primary',
            default                                 => 'secondary',
        };
        return "<span class='badge bg-{$color}'>" . strtoupper(str_replace('_', ' ', $this->action)) . "</span>";
    }
}