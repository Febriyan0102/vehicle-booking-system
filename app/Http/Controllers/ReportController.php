<?php

namespace App\Http\Controllers;

use App\Exports\BookingExport;
use App\Models\Booking;
use App\Models\Region;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function buildQuery(Request $request)
    {
        $query = Booking::with(['user','vehicle','driver','region','approver1','approver2']);
        if ($request->filled('date_from')) $query->whereDate('departure_datetime', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('departure_datetime', '<=', $request->date_to);
        if ($request->filled('status'))    $query->where('status',    $request->status);
        if ($request->filled('region_id')) $query->where('region_id', $request->region_id);
        return $query;
    }

    public function index(Request $request)
    {
        $bookings = $this->buildQuery($request)->latest()->paginate(20)->withQueryString();
        $regions  = Region::where('is_active', true)->orderBy('name')->get();
        return view('reports.index', compact('bookings', 'regions'));
    }

    public function export(Request $request)
    {
        $filename = 'laporan-booking-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new BookingExport($request->only(['date_from','date_to','status','region_id'])), $filename);
    }
}