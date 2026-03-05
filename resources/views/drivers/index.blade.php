@extends('layouts.app')
@section('title','Driver')
@section('page-title','Manajemen Driver')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0"><i class="bi bi-person-badge me-2 text-primary"></i>Data Driver</h6>
        <a href="{{ route('drivers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Driver</a>
    </div>

    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2">
                <div class="col-12 col-sm-5 col-lg-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="🔍 Nama, No. SIM, Telepon...">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status')=='available'?'selected':'' }}>Tersedia</option>
                        <option value="on_duty"   {{ request('status')=='on_duty'?'selected':'' }}>Bertugas</option>
                        <option value="off"       {{ request('status')=='off'?'selected':'' }}>Off</option>
                        <option value="inactive"  {{ request('status')=='inactive'?'selected':'' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-6 col-sm-4 col-lg-3">
                    <select name="region_id" class="form-select form-select-sm">
                        <option value="">Semua Region</option>
                        @foreach($regions as $r)
                        <option value="{{ $r->id }}" {{ request('region_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Driver</th>
                        <th class="d-none d-md-table-cell">No. SIM</th>
                        <th class="d-none d-sm-table-cell">Tipe SIM</th>
                        <th class="d-none d-lg-table-cell">Exp. SIM</th>
                        <th class="d-none d-md-table-cell">Telepon</th>
                        <th class="d-none d-lg-table-cell">Region</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $d)
                    <tr class="{{ $d->isLicenseExpired() ? 'table-danger' : ($d->isLicenseExpiringSoon() ? 'table-warning' : '') }}">
                        <td>
                            <div class="fw-semibold" style="font-size:.85rem">{{ $d->name }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $d->region->name }}</div>
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">{{ $d->license_number }}</td>
                        <td class="d-none d-sm-table-cell"><span class="badge bg-secondary">SIM {{ $d->license_type }}</span></td>
                        <td class="d-none d-lg-table-cell" style="font-size:.8rem">
                            {{ $d->license_expiry->format('d M Y') }}
                            {!! $d->license_status !!}
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">{{ $d->phone }}</td>
                        <td class="d-none d-lg-table-cell" style="font-size:.83rem">{{ $d->region->name }}</td>
                        <td>
                            @php $sc = match($d->status) { 'available'=>'success','on_duty'=>'primary','off'=>'warning text-dark',default=>'secondary' };
                                 $sl = match($d->status) { 'available'=>'Tersedia','on_duty'=>'Bertugas','off'=>'Off',default=>'Tidak Aktif' }; @endphp
                            <span class="badge bg-{{ $sc }}">{{ $sl }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('drivers.edit',$d) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('drivers.destroy',$d) }}" method="POST" onsubmit="return confirm('Hapus driver {{ $d->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-person-x fs-1 d-block mb-2 opacity-25"></i>Tidak ada data driver
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($drivers->hasPages())
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:.78rem">{{ $drivers->firstItem() }}–{{ $drivers->lastItem() }} dari {{ $drivers->total() }}</div>
        {{ $drivers->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection