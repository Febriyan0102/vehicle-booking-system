<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Vehicle;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct(private readonly ActivityLogService $log) {}

    private function rules(?int $id = null): array
    {
        return [
            'license_plate'      => 'required|string|max:20|unique:vehicles,license_plate' . ($id ? ",{$id}" : ''),
            'brand'              => 'required|string|max:60',
            'model'              => 'required|string|max:60',
            'year'               => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'type'               => 'required|in:passenger,cargo',
            'ownership'          => 'required|in:company,rental',
            'region_id'          => 'required|exists:regions,id',
            'capacity'           => 'required|integer|min:1',
            'fuel_type'          => 'required|in:solar,pertalite,pertamax,premium',
            'current_km'         => 'nullable|numeric|min:0',
            'last_service_date'  => 'nullable|date',
            'last_service_km'    => 'nullable|numeric|min:0',
            'service_interval_km'=> 'nullable|integer|min:1000',
            'status'             => 'required|in:available,in_use,maintenance,inactive',
            'notes'              => 'nullable|string|max:500',
        ];
    }

    public function index(Request $request)
    {
        $query = Vehicle::with('region');
        if ($request->filled('search'))    $query->where(fn($q) => $q->where('license_plate','like',"%{$request->search}%")->orWhere('brand','like',"%{$request->search}%")->orWhere('model','like',"%{$request->search}%"));
        if ($request->filled('type'))      $query->where('type',      $request->type);
        if ($request->filled('status'))    $query->where('status',    $request->status);
        if ($request->filled('ownership')) $query->where('ownership', $request->ownership);
        if ($request->filled('region_id')) $query->where('region_id', $request->region_id);

        $vehicles = $query->latest()->paginate(15)->withQueryString();
        $regions  = Region::where('is_active', true)->orderBy('name')->get();

        return view('vehicles.index', compact('vehicles', 'regions'));
    }

    public function create()
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('vehicles.form', compact('regions'));
    }

    public function store(Request $request)
    {
        $data    = $request->validate($this->rules());
        $vehicle = Vehicle::create($data);
        $this->log->log('create_vehicle', $vehicle, null, $vehicle->toArray());
        return redirect()->route('vehicles.index')->with('success', "Kendaraan {$vehicle->license_plate} berhasil ditambahkan.");
    }

    public function edit(Vehicle $vehicle)
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('vehicles.form', compact('vehicle', 'regions'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate($this->rules($vehicle->id));
        $old  = $vehicle->toArray();
        $vehicle->update($data);
        $this->log->log('update_vehicle', $vehicle, $old, $vehicle->fresh()->toArray());
        return redirect()->route('vehicles.index')->with('success', "Kendaraan {$vehicle->license_plate} berhasil diperbarui.");
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->status === 'in_use') {
            return back()->with('error', 'Kendaraan sedang digunakan.');
        }
        $this->log->log('delete_vehicle', $vehicle, $vehicle->toArray(), null);
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}