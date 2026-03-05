@extends('layouts.app')
@section('title','Pengguna')
@section('page-title','Manajemen Pengguna')

@section('content')
<div class="card">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0"><i class="bi bi-people me-2 text-primary"></i>Data Pengguna</h6>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Pengguna</a>
    </div>
    <div class="card-body border-bottom py-3 px-4" style="background:#f8fafc">
        <form method="GET">
            <div class="row g-2">
                <div class="col-12 col-sm-5 col-lg-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="🔍 Nama atau email...">
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Semua Role</option>
                        <option value="admin"    {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                        <option value="approver" {{ request('role')=='approver'?'selected':'' }}>Approver</option>
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th class="d-none d-sm-table-cell">Email</th>
                        <th>Role</th>
                        <th class="d-none d-md-table-cell">Region</th>
                        <th class="d-none d-md-table-cell">Telepon</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle text-white d-grid fw-bold flex-shrink-0"
                                     style="width:36px;height:36px;display:grid;place-items:center;
                                            background:{{ $u->role==='admin'?'#1e3a5f':'#2d5a9e' }};font-size:.78rem">
                                    {{ strtoupper(substr($u->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:.85rem">{{ $u->name }}</div>
                                    <div class="text-muted d-sm-none" style="font-size:.72rem">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-sm-table-cell" style="font-size:.83rem">{{ $u->email }}</td>
                        <td>
                            <span class="badge {{ $u->role==='admin'?'bg-dark':'bg-primary' }}">{{ ucfirst($u->role) }}</span>
                            @if($u->approver_level)<span class="badge bg-secondary ms-1">L{{ $u->approver_level }}</span>@endif
                        </td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">{{ $u->region?->name ?? '—' }}</td>
                        <td class="d-none d-md-table-cell" style="font-size:.83rem">{{ $u->phone ?? '—' }}</td>
                        <td><span class="badge {{ $u->is_active?'bg-success':'bg-danger' }}">{{ $u->is_active?'Aktif':'Non-Aktif' }}</span></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy',$u) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>Tidak ada data pengguna
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="text-muted" style="font-size:.78rem">{{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }}</div>
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection