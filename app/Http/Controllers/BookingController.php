<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Region;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService) {}

    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Booking::with(['user','vehicle','driver','region','approver1','approver2']);

        if ($user->isApprover()) {
            $query->where(function ($q) use ($user) {
                $user->approver_level === 1
                    ? $q->where('approver1_id', $user->id)
                    : $q->where('approver2_id', $user->id);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('booking_code', 'like', "%{$s}%")
                  ->orWhere('destination', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('region_id')) $query->where('region_id', $request->region_id);
        if ($request->filled('date_from')) $query->whereDate('departure_datetime', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('departure_datetime', '<=', $request->date_to);

        $bookings = $query->latest()->paginate(15)->withQueryString();
        $regions  = Region::where('is_active', true)->orderBy('name')->get();

        return view('bookings.index', compact('bookings', 'regions'));
    }

    public function create()
    {
        $vehicles  = Vehicle::where('status', 'available')->with('region')->orderBy('brand')->get();
        $drivers   = Driver::where('status', 'available')->with('region')->orderBy('name')->get();
        $approversL1 = User::where('role', 'approver')->where('approver_level', 1)->where('is_active', true)->get();
        $approversL2 = User::where('role', 'approver')->where('approver_level', 2)->where('is_active', true)->get();
        $regions   = Region::where('is_active', true)->orderBy('name')->get();

        return view('bookings.create', compact('vehicles', 'drivers', 'approversL1', 'approversL2', 'regions'));
    }

    public function store(BookingRequest $request)
    {
        $booking = $this->bookingService->create($request->validated());
        return redirect()->route('bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} berhasil dibuat dan menunggu persetujuan.");
    }

    public function show(Booking $booking)
    {
        $booking->load(['user','vehicle','driver','region','approver1','approver2']);
        return view('bookings.show', compact('booking'));
    }

    public function approvalAction(Request $request, Booking $booking)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes'  => 'nullable|string|max:500',
            'reason' => 'required_if:action,reject|nullable|string|max:500',
        ]);

        $user  = Auth::user();
        $level = $user->approver_level;

        if (!$booking->canBeActedOn($user)) {
            return back()->with('error', 'Anda tidak berwenang atau booking sudah diproses.');
        }

        if ($request->action === 'approve') {
            $this->bookingService->approve($booking, $level, $request->notes);
            $msg = "Booking {$booking->booking_code} berhasil disetujui.";
        } else {
            $this->bookingService->reject($booking, $request->reason, $level);
            $msg = "Booking {$booking->booking_code} telah ditolak.";
        }

        return redirect()->route('bookings.index')->with('success', $msg);
    }

    public function destroy(Booking $booking)
    {
        if (!in_array($booking->status, ['waiting_approval_1', 'rejected', 'cancelled'])) {
            return back()->with('error', 'Booking tidak dapat dihapus pada status ini.');
        }
        $this->bookingService->delete($booking);
        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}