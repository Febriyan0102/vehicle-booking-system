<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Region;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function __construct(private readonly ActivityLogService $log) {}

    private function rules(?int $id = null): array
    {
        return [
            'name'           => 'required|string|max:100',
            'license_number' => 'required|string|max:30|unique:drivers,license_number' . ($id ? ",{$id}" : ''),
            'license_type'   => 'required|in:A,B1,B2,C',
            'license_expiry' => 'required|date',
            'phone'          => 'required|string|max:20',
            'address'        => 'nullable|string|max:255',
            'region_id'      => 'required|exists:regions,id',
            'status'         => 'required|in:available,on_duty,off,inactive',
        ];
    }

    public function index(Request $request)
    {
        $query = Driver::with('region');
        if ($request->filled('search'))    $query->where(fn($q) => $q->where('name','like',"%{$request->search}%")->orWhere('license_number','like',"%{$request->search}%")->orWhere('phone','like',"%{$request->search}%"));
        if ($request->filled('status'))    $query->where('status',    $request->status);
        if ($request->filled('region_id')) $query->where('region_id', $request->region_id);

        $drivers = $query->latest()->paginate(15)->withQueryString();
        $regions = Region::where('is_active', true)->orderBy('name')->get();

        return view('drivers.index', compact('drivers', 'regions'));
    }

    public function create()
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('drivers.form', compact('regions'));
    }

    public function store(Request $request)
    {
        $data   = $request->validate($this->rules());
        $driver = Driver::create($data);
        $this->log->log('create_driver', $driver, null, $driver->toArray());
        return redirect()->route('drivers.index')->with('success', "Driver {$driver->name} berhasil ditambahkan.");
    }

    public function edit(Driver $driver)
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('drivers.form', compact('driver', 'regions'));
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate($this->rules($driver->id));
        $old  = $driver->toArray();
        $driver->update($data);
        $this->log->log('update_driver', $driver, $old, $driver->fresh()->toArray());
        return redirect()->route('drivers.index')->with('success', "Driver {$driver->name} berhasil diperbarui.");
    }

    public function destroy(Driver $driver)
    {
        if ($driver->status === 'on_duty') {
            return back()->with('error', 'Driver sedang bertugas.');
        }
        $this->log->log('delete_driver', $driver, $driver->toArray(), null);
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver berhasil dihapus.');
    }
}