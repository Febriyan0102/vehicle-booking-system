@extends('layouts.app')
@section('title', isset($user)?'Edit Pengguna':'Tambah Pengguna')
@section('page-title', isset($user)?'Edit Pengguna':'Tambah Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-plus me-2 text-primary"></i>{{ isset($user)?'Edit':'Tambah' }} Pengguna</span>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form action="{{ isset($user)?route('users.update',$user):route('users.store') }}" method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif
                    <div class="row g-3">
                        <!-- Nama Lengkap -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name',$user->name??'') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <!-- Email -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email',$user->email??'') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <!-- Password -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">
                                Password 
                                @if(isset($user)) <span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span> @else <span class="text-danger">*</span> @endif
                            </label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ !isset($user)?'required':'' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <!-- Konfirmasi Password -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                        <!-- Role -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" onchange="toggleLevel()" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role',$user->role??'')=='admin'?'selected':'' }}>Admin</option>
                                <option value="approver" {{ old('role',$user->role??'')=='approver'?'selected':'' }}>Approver</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <!-- Level Approver -->
                        <div class="col-12 col-md-6" id="levelWrap" style="display:none">
                            <label class="form-label">Level Approver <span class="text-danger">*</span></label>
                            <select name="approver_level" class="form-select @error('approver_level') is-invalid @enderror">
                                <option value="">-- Pilih Level --</option>
                                <option value="1" {{ old('approver_level',$user->approver_level??'')=='1'?'selected':'' }}>Level 1 — Supervisor</option>
                                <option value="2" {{ old('approver_level',$user->approver_level??'')=='2'?'selected':'' }}>Level 2 — Manager</option>
                            </select>
                            @error('approver_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <!-- Region -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Region</label>
                            <select name="region_id" class="form-select w-100">
                                <option value="">-- Semua Region --</option>
                                @foreach($regions as $r)
                                <option value="{{ $r->id }}" {{ old('region_id',$user->region_id??'')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Telepon -->
                        <div class="col-12 col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone',$user->phone??'') }}" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <!-- Aktif -->
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $user->is_active??true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="isActive">Akun Aktif</label>
                            </div>
                        </div>
                        <!-- Buttons -->
                        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i>{{ isset($user)?'Simpan Perubahan':'Tambah Pengguna' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleLevel() {
    const r = document.getElementById('roleSelect').value;
    document.getElementById('levelWrap').style.display = r === 'approver' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleLevel);
</script>
@endpush