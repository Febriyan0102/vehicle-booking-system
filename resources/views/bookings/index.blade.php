@extends('layouts.app')
@section('title','Daftar Booking')
@section('page-title','Daftar Booking Kendaraan')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-auto me-auto">
                <h6 class="mb-0"><i class="bi bi-calendar2-check me-2 text-primary"></i>Daftar Booking</h6>
            </div>
            @if(auth()->user()->isAdmin())
            <div class="col-auto">
                <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Buat Booking
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Filter --}}
    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2">
                <div class="col-12 col-sm-6 col-lg-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control form-control-sm" placeholder="🔍 Kode, tujuan, pemohon...">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="waiting_approval_1" {{ request('status')=='waiting_approval_1'?'selected':'' }}>Menunggu L1</option>
                        <option value="waiting_approval_2" {{ request('status')=='waiting_approval_2'?'selected':'' }}>Menunggu L2</option>
                        <option value="approved"           {{ request('status')=='approved'?'selected':'' }}>Disetujui</option>
                        <option value="rejected"           {{ request('status')=='rejected'?'selected':'' }}>Ditolak</option>
                        <option value="in_progress"        {{ request('status')=='in_progress'?'selected':'' }}>Perjalanan</option>
                        <option value="completed"          {{ request('status')=='completed'?'selected':'' }}>Selesai</option>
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
                <div class="col-6 col-sm-3 col-lg-2">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm" placeholder="Dari">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm" placeholder="Sampai">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemohon</th>
                        <th class="d-none d-md-table-cell">Kendaraan</th>
                        <th class="d-none d-md-table-cell">Tujuan</th>
                        <th class="d-none d-lg-table-cell">Berangkat</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td>
                            <div class="fw-semibold text-primary" style="font-size:.85rem">{{ $b->booking_code }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $b->created_at->format('d M Y') }}</div>
                        </td>
                        <td>
                            <div style="font-size:.85rem">{{ $b->user->name }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ $b->region->name }}</div>
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">
                            {{ $b->vehicle->brand }} {{ $b->vehicle->model }}<br>
                            <span class="text-muted" style="font-size:.72rem">{{ $b->vehicle->license_plate }}</span>
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem;max-width:160px">
                            <span class="d-block text-truncate" style="max-width:150px" title="{{ $b->destination }}">{{ $b->destination }}</span>
                        </td>
                        <td class="d-none d-lg-table-cell" style="font-size:.8rem">
                            {{ $b->departure_datetime->format('d M Y') }}<br>
                            <span class="text-muted">{{ $b->departure_datetime->format('H:i') }}</span>
                        </td>
                        <td>{!! $b->status_badge !!}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                <a href="{{ route('bookings.show', $b) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin() && in_array($b->status, ['waiting_approval_1','rejected','cancelled']))
                                <form action="{{ route('bookings.destroy', $b) }}" method="POST"
                                      onsubmit="return confirm('Hapus booking {{ $b->booking_code }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                            Tidak ada data booking
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($bookings->hasPages())
    <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3">
        <div class="text-muted" style="font-size:.78rem">
            Menampilkan {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }} data
        </div>
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection