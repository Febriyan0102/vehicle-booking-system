@extends('layouts.app')
@section('title','Kendaraan')
@section('page-title','Manajemen Kendaraan')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0"><i class="bi bi-car-front me-2 text-primary"></i>Data Kendaraan</h6>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Kendaraan</a>
    </div>

    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2">
                <div class="col-12 col-sm-6 col-lg-3">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="🔍 Plat, merek, model...">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        <option value="passenger" {{ request('type')=='passenger'?'selected':'' }}>Angkutan Orang</option>
                        <option value="cargo"     {{ request('type')=='cargo'?'selected':'' }}>Angkutan Barang</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="available"   {{ request('status')=='available'?'selected':'' }}>Tersedia</option>
                        <option value="in_use"       {{ request('status')=='in_use'?'selected':'' }}>Digunakan</option>
                        <option value="maintenance" {{ request('status')=='maintenance'?'selected':'' }}>Maintenance</option>
                        <option value="inactive"    {{ request('status')=='inactive'?'selected':'' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="ownership" class="form-select form-select-sm">
                        <option value="">Semua Kepemilikan</option>
                        <option value="company" {{ request('ownership')=='company'?'selected':'' }}>Perusahaan</option>
                        <option value="rental"  {{ request('ownership')=='rental'?'selected':'' }}>Sewa</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="region_id" class="form-select form-select-sm">
                        <option value="">Semua Region</option>
                        @foreach($regions as $r)
                        <option value="{{ $r->id }}" {{ request('region_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kendaraan</th>
                        <th class="d-none d-sm-table-cell">No. Polisi</th>
                        <th class="d-none d-sm-table-cell">Jenis</th>
                        <th class="d-none d-md-table-cell">Region</th>
                        <th class="d-none d-lg-table-cell">KM / Service</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $v)
                    <tr class="{{ $v->needsService() ? 'table-warning' : '' }}">
                        <td>
                            <div class="fw-semibold" style="font-size:.85rem">{{ $v->brand }} {{ $v->model }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $v->year }} · {{ ucfirst($v->ownership) }} · {{ strtoupper($v->fuel_type) }}</div>
                        </td>
                        <td class="d-none d-sm-table-cell">
                            <span class="badge bg-light text-dark border fw-semibold">{{ $v->license_plate }}</span>
                        </td>
                        <td class="d-none d-sm-table-cell">
                            <span class="badge {{ $v->type==='passenger'?'bg-info text-dark':'bg-warning text-dark' }}">
                                {{ $v->type==='passenger'?'Orang':'Barang' }}
                            </span>
                            <div class="text-muted mt-1" style="font-size:.7rem">{{ $v->capacity }} seat</div>
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">{{ $v->region->name }}</td>
                        <td class="d-none d-lg-table-cell">
                            <div style="font-size:.8rem">{{ number_format($v->current_km,0,',','.') }} km</div>
                            @if($v->needsService())
                            <span class="badge bg-danger" style="font-size:.65rem"><i class="bi bi-tools me-1"></i>Perlu Service</span>
                            @else
                            <div class="text-muted" style="font-size:.7rem">Service dalam {{ number_format($v->km_to_service,0,',','.') }} km</div>
                            @endif
                        </td>
                        <td>{!! $v->status_badge !!}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('vehicles.edit', $v) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('vehicles.destroy', $v) }}" method="POST" onsubmit="return confirm('Hapus kendaraan {{ $v->license_plate }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-car-front fs-1 d-block mb-2 opacity-25"></i>Tidak ada data kendaraan
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($vehicles->hasPages())
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:.78rem">{{ $vehicles->firstItem() }}–{{ $vehicles->lastItem() }} dari {{ $vehicles->total() }}</div>
        {{ $vehicles->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection