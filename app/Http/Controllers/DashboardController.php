<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /* ── Summary Cards ── */
        $summary = [
            'total_vehicles'     => Vehicle::where('status', '!=', 'inactive')->count(),
            'available_vehicles' => Vehicle::where('status', 'available')->count(),
            'total_drivers'      => Driver::where('status', '!=', 'inactive')->count(),
            'available_drivers'  => Driver::where('status', 'available')->count(),
            'total_bookings'     => Booking::count(),
            'pending_approvals'  => Booking::whereIn('status', ['waiting_approval_1', 'waiting_approval_2'])->count(),
        ];

        /* ── Status counts for donut ── */
        $statusCounts = Booking::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        /* ── Monthly bookings last 12 months ── */
        $monthlyData = Booking::select(
                DB::raw('YEAR(departure_datetime) as year'),
                DB::raw('MONTH(departure_datetime) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('departure_datetime', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();

        /* ── Top 5 vehicles ── */
        $topVehicles = Booking::select('vehicle_id', DB::raw('count(*) as usage_count'))
            ->with('vehicle')
            ->whereIn('status', ['approved', 'in_progress', 'completed'])
            ->groupBy('vehicle_id')
            ->orderByDesc('usage_count')
            ->limit(5)
            ->get();

        /* ── Vehicle status breakdown ── */
        $vehicleStatus = Vehicle::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        /* ── Vehicles needing service ── */
        $needService = Vehicle::get()->filter(fn($v) => $v->needsService())->count();

        /* ── Drivers with expiring SIM ── */
        $expiringDrivers = Driver::where('license_expiry', '<=', now()->addDays(30))
            ->where('status', '!=', 'inactive')
            ->with('region')
            ->get();

        return view('dashboard.index', compact(
            'summary', 'statusCounts', 'monthlyData',
            'topVehicles', 'vehicleStatus', 'needService', 'expiringDrivers'
        ));
    }
}