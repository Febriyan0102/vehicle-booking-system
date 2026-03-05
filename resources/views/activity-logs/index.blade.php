@extends('layouts.app')
@section('title','Log Aktivitas')
@section('page-title','Log Aktivitas Sistem')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4">
        <h6 class="mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Log Aktivitas Sistem</h6>
    </div>
    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2">
                <div class="col-12 col-sm-4 col-lg-3">
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Pengguna</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="model_type" class="form-select form-select-sm">
                        <option value="">Semua Model</option>
                        <option value="Booking" {{ request('model_type')=='Booking'?'selected':'' }}>Booking</option>
                        <option value="Vehicle" {{ request('model_type')=='Vehicle'?'selected':'' }}>Kendaraan</option>
                        <option value="Driver"  {{ request('model_type')=='Driver'?'selected':'' }}>Driver</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0" style="font-size:.82rem">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th class="d-none d-md-table-cell">Model</th>
                        <th class="d-none d-sm-table-cell">Deskripsi</th>
                        <th class="d-none d-xl-table-cell">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td style="white-space:nowrap">
                            <div>{{ $log->created_at->format('d M Y') }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $log->user?->name ?? 'System' }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $log->user?->role ?? '' }}</div>
                        </td>
                        <td>{!! $log->action_badge !!}</td>
                        <td class="d-none d-md-table-cell">
                            <span class="badge bg-light text-dark border">{{ $log->model_type }}</span>
                            <span class="text-muted ms-1">#{{ $log->model_id }}</span>
                        </td>
                        <td class="d-none d-sm-table-cell">{{ $log->description }}</td>
                        <td class="d-none d-xl-table-cell text-muted">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-1 d-block mb-2 opacity-25"></i>Tidak ada log aktivitas
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:.78rem">{{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }}</div>
        {{ $logs->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection