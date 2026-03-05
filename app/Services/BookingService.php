<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(private readonly ActivityLogService $log) {}

    public function create(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $booking = Booking::create(array_merge($data, [
                'user_id' => Auth::id(),
                'status'  => 'waiting_approval_1',
            ]));

            Vehicle::findOrFail($data['vehicle_id'])->update(['status' => 'in_use']);
            Driver::findOrFail($data['driver_id'])->update(['status' => 'on_duty']);

            $this->log->log('create_booking', $booking, null, $booking->toArray());

            return $booking;
        });
    }

    public function approve(Booking $booking, int $level, ?string $notes): Booking
    {
        return DB::transaction(function () use ($booking, $level, $notes) {
            $old = $booking->toArray();

            if ($level === 1) {
                $booking->update([
                    'status'          => 'waiting_approval_2',
                    'approver1_notes' => $notes,
                    'approved1_at'    => now(),
                ]);
            } else {
                $booking->update([
                    'status'          => 'approved',
                    'approver2_notes' => $notes,
                    'approved2_at'    => now(),
                ]);
            }

            $this->log->log("approve_level_{$level}", $booking, $old, $booking->fresh()->toArray());

            return $booking->fresh();
        });
    }

    public function reject(Booking $booking, string $reason, int $level): Booking
    {
        return DB::transaction(function () use ($booking, $reason, $level) {
            $old = $booking->toArray();

            $booking->update([
                'status'           => 'rejected',
                'rejection_reason' => $reason,
            ]);

            // Release vehicle & driver
            Vehicle::find($booking->vehicle_id)?->update(['status' => 'available']);
            Driver::find($booking->driver_id)?->update(['status' => 'available']);

            $this->log->log("reject_level_{$level}", $booking, $old, $booking->fresh()->toArray());

            return $booking->fresh();
        });
    }

    public function delete(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            // If booking holds resources, release them
            if (in_array($booking->status, ['waiting_approval_1', 'waiting_approval_2'])) {
                Vehicle::find($booking->vehicle_id)?->update(['status' => 'available']);
                Driver::find($booking->driver_id)?->update(['status' => 'available']);
            }
            $this->log->log('delete_booking', $booking, $booking->toArray(), null);
            $booking->delete();
        });
    }
}