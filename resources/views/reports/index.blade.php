@extends('layouts.app')
@section('title','Laporan')
@section('page-title','Laporan Penggunaan Kendaraan')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4">
        <div class="row g-2 align-items-center">
            <div class="col-auto me-auto">
                <h6 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan Booking Kendaraan</h6>
            </div>
            <div class="col-auto">
                <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </a>
            </div>
        </div>
    </div>

    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-sm-3 col-lg-2">
                    <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="waiting_approval_1" {{ request('status')=='waiting_approval_1'?'selected':'' }}>Tunggu L1</option>
                        <option value="waiting_approval_2" {{ request('status')=='waiting_approval_2'?'selected':'' }}>Tunggu L2</option>
                        <option value="approved"           {{ request('status')=='approved'?'selected':'' }}>Disetujui</option>
                        <option value="rejected"           {{ request('status')=='rejected'?'selected':'' }}>Ditolak</option>
                        <option value="completed"          {{ request('status')=='completed'?'selected':'' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <label class="form-label small fw-semibold mb-1">Region</label>
                    <select name="region_id" class="form-select form-select-sm">
                        <option value="">Semua Region</option>
                        @foreach($regions as $r)
                        <option value="{{ $r->id }}" {{ request('region_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>

    {{-- Summary Strip --}}
    <div class="card-body border-bottom py-3 px-4">
        <div class="row g-2 text-center">
            @php
                $all = $bookings->getCollection();
                $strips = [
                    ['label'=>'Total','val'=>$bookings->total(),'color'=>'primary'],
                    ['label'=>'Disetujui','val'=>$all->where('status','approved')->count() + $all->where('status','completed')->count(),'color'=>'success'],
                    ['label'=>'Ditolak','val'=>$all->where('status','rejected')->count(),'color'=>'danger'],
                    ['label'=>'Pending','val'=>$all->whereIn('status',['waiting_approval_1','waiting_approval_2'])->count(),'color'=>'warning text-dark'],
                ];
            @endphp
            @foreach($strips as $s)
            <div class="col-6 col-sm-3">
                <div class="p-2 rounded-3 border">
                    <div class="fs-4 fw-bold text-{{ $s['color'] }}">{{ $s['val'] }}</div>
                    <div class="small text-muted">{{ $s['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0" style="font-size:.82rem">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemohon</th>
                        <th class="d-none d-md-table-cell">Kendaraan</th>
                        <th class="d-none d-sm-table-cell">Tujuan</th>
                        <th class="d-none d-lg-table-cell">Berangkat</th>
                        <th class="d-none d-xl-table-cell">Kembali</th>
                        <th>Status</th>
                        <th class="d-none d-xl-table-cell">BBM</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td class="fw-semibold text-primary">{{ $b->booking_code }}</td>
                        <td>
                            <div>{{ $b->user->name }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $b->region->name }}</div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            {{ $b->vehicle->brand }} {{ $b->vehicle->model }}<br>
                            <span class="text-muted" style="font-size:.7rem">{{ $b->vehicle->license_plate }}</span>
                        </td>
                        <td class="d-none d-sm-table-cell" style="max-width:140px">
                            <span class="d-block text-truncate" style="max-width:140px" title="{{ $b->destination }}">{{ $b->destination }}</span>
                        </td>
                        <td class="d-none d-lg-table-cell">{{ $b->departure_datetime->format('d M Y') }}</td>
                        <td class="d-none d-xl-table-cell">{{ $b->return_datetime->format('d M Y') }}</td>
                        <td>{!! $b->status_badge !!}</td>
                        <td class="d-none d-xl-table-cell">{{ $b->fuel_used ? $b->fuel_used.' L' : '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2 opacity-25"></i>Tidak ada data untuk filter ini
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bookings->hasPages())
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:.78rem">{{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }}</div>
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection