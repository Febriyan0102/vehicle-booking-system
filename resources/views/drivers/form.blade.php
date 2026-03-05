@extends('layouts.app')
@section('title', isset($driver)?'Edit Driver':'Tambah Driver')
@section('page-title', isset($driver)?'Edit Driver':'Tambah Driver')

@section('content')
<div class="row justify-content-center">
<div class="col-12 col-lg-8">
<div class="card">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge me-2 text-primary"></i>{{ isset($driver)?'Edit':'Tambah' }} Driver</span>
        <a href="{{ route('drivers.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body p-4">
        @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0 ps-3 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <form action="{{ isset($driver)?route('drivers.update',$driver):route('drivers.store') }}" method="POST">
            @csrf @if(isset($driver)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Driver <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name',$driver->name??'') }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone',$driver->phone??'') }}"
                           class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor SIM <span class="text-danger">*</span></label>
                    <input type="text" name="license_number" value="{{ old('license_number',$driver->license_number??'') }}"
                           class="form-control @error('license_number') is-invalid @enderror" required>
                    @error('license_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipe SIM <span class="text-danger">*</span></label>
                    <select name="license_type" class="form-select @error('license_type') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['A','B1','B2','C'] as $lt)
                        <option value="{{ $lt }}" {{ old('license_type',$driver->license_type??'')==$lt?'selected':'' }}>SIM {{ $lt }}</option>
                        @endforeach
                    </select>
                    @error('license_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Exp. SIM <span class="text-danger">*</span></label>
                    <input type="date" name="license_expiry"
                           value="{{ old('license_expiry', isset($driver->license_expiry)?$driver->license_expiry->format('Y-m-d'):'') }}"
                           class="form-control @error('license_expiry') is-invalid @enderror" required>
                    @error('license_expiry')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Region <span class="text-danger">*</span></label>
                    <select name="region_id" class="form-select @error('region_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Region --</option>
                        @foreach($regions as $r)
                        <option value="{{ $r->id }}" {{ old('region_id',$driver->region_id??'')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="available" {{ old('status',$driver->status??'available')=='available'?'selected':'' }}>Tersedia</option>
                        <option value="on_duty"   {{ old('status',$driver->status??'')=='on_duty'?'selected':'' }}>Bertugas</option>
                        <option value="off"       {{ old('status',$driver->status??'')=='off'?'selected':'' }}>Off</option>
                        <option value="inactive"  {{ old('status',$driver->status??'')=='inactive'?'selected':'' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="address" value="{{ old('address',$driver->address??'') }}" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                    <a href="{{ route('drivers.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>{{ isset($driver)?'Simpan Perubahan':'Tambah Driver' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection