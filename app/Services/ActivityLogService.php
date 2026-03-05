<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    public function log(
        string  $action,
        Model   $model,
        ?array  $old    = null,
        ?array  $new    = null,
        ?string $desc   = null
    ): void {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'model_type'  => class_basename($model),
            'model_id'    => $model->getKey(),
            'old_values'  => $old,
            'new_values'  => $new,
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::userAgent(),
            'description' => $desc ?? $this->buildDescription($action, $model),
        ]);
    }

    private function buildDescription(string $action, Model $model): string
    {
        $by  = Auth::user()?->name ?? 'System';
        $id  = $model->getKey();
        $code = method_exists($model, 'booking_code') ? " ({$model->booking_code})" : '';
        if (isset($model->booking_code)) $code = " ({$model->booking_code})";

        return match($action) {
            'create_booking'  => "{$by} membuat booking baru #{$id}{$code}",
            'update_booking'  => "{$by} mengubah booking #{$id}{$code}",
            'delete_booking'  => "{$by} menghapus booking #{$id}{$code}",
            'approve_level_1' => "{$by} menyetujui booking #{$id}{$code} (Level 1)",
            'approve_level_2' => "{$by} menyetujui booking #{$id}{$code} (Level 2)",
            'reject_level_1'  => "{$by} menolak booking #{$id}{$code} (Level 1)",
            'reject_level_2'  => "{$by} menolak booking #{$id}{$code} (Level 2)",
            'create_vehicle'  => "{$by} menambah kendaraan #{$id}",
            'update_vehicle'  => "{$by} mengubah data kendaraan #{$id}",
            'delete_vehicle'  => "{$by} menghapus kendaraan #{$id}",
            'create_driver'   => "{$by} menambah driver #{$id}",
            'update_driver'   => "{$by} mengubah data driver #{$id}",
            'delete_driver'   => "{$by} menghapus driver #{$id}",
            default           => "{$by} melakukan '{$action}' pada #{$id}",
        };
    }
}