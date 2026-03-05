@extends('layouts.app')
@section('title', isset($vehicle) ? 'Edit Kendaraan' : 'Tambah Kendaraan')
@section('page-title', isset($vehicle) ? 'Edit Kendaraan' : 'Tambah Kendaraan')

@section('content')
<div class="row justify-content-center">
<div class="col-12 col-xl-10">
<div class="card">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-car-front me-2 text-primary"></i>{{ isset($vehicle)?'Edit':'Tambah' }} Kendaraan</span>
        <a href="{{ route('vehicles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body p-4">
        @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0 ps-3 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form action="{{ isset($vehicle) ? route('vehicles.update',$vehicle) : route('vehicles.store') }}" method="POST">
            @csrf @if(isset($vehicle)) @method('PUT') @endif
            <div class="row g-3">

                <div class="col-12"><div class="section-divider">Identitas Kendaraan</div></div>

                <div class="col-md-3">
                    <label class="form-label">No. Polisi <span class="text-danger">*</span></label>
                    <input type="text" name="license_plate" value="{{ old('license_plate',$vehicle->license_plate??'') }}"
                           class="form-control @error('license_plate') is-invalid @enderror"
                           style="text-transform:uppercase" placeholder="DD 1234 AB" required>
                    @error('license_plate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Merek <span class="text-danger">*</span></label>
                    <input type="text" name="brand" value="{{ old('brand',$vehicle->brand??'') }}"
                           class="form-control @error('brand') is-invalid @enderror" placeholder="Toyota, Mitsubishi..." required>
                    @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Model <span class="text-danger">*</span></label>
                    <input type="text" name="model" value="{{ old('model',$vehicle->model??'') }}"
                           class="form-control @error('model') is-invalid @enderror" placeholder="Fortuner, L300..." required>
                    @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun <span class="text-danger">*</span></label>
                    <input type="number" name="year" value="{{ old('year',$vehicle->year??date('Y')) }}"
                           class="form-control @error('year') is-invalid @enderror"
                           min="2000" max="{{ date('Y')+1 }}" required>
                    @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        <option value="passenger" {{ old('type',$vehicle->type??'')=='passenger'?'selected':'' }}>Angkutan Orang</option>
                        <option value="cargo"     {{ old('type',$vehicle->type??'')=='cargo'?'selected':'' }}>Angkutan Barang</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kepemilikan <span class="text-danger">*</span></label>
                    <select name="ownership" class="form-select @error('ownership') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        <option value="company" {{ old('ownership',$vehicle->ownership??'')=='company'?'selected':'' }}>Perusahaan</option>
                        <option value="rental"  {{ old('ownership',$vehicle->ownership??'')=='rental'?'selected':'' }}>Sewa</option>
                    </select>
                    @error('ownership')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kapasitas (seat) <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity',$vehicle->capacity??'') }}"
                           class="form-control @error('capacity') is-invalid @enderror" min="1" required>
                    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis BBM <span class="text-danger">*</span></label>
                    <select name="fuel_type" class="form-select @error('fuel_type') is-invalid @enderror" required>
                        @foreach(['solar','pertalite','pertamax','premium'] as $ft)
                        <option value="{{ $ft }}" {{ old('fuel_type',$vehicle->fuel_type??'solar')==$ft?'selected':'' }}>{{ ucfirst($ft) }}</option>
                        @endforeach
                    </select>
                    @error('fuel_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12"><div class="section-divider mt-1">Penempatan & Status</div></div>

                <div class="col-md-4">
                    <label class="form-label">Region <span class="text-danger">*</span></label>
                    <select name="region_id" class="form-select @error('region_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Region --</option>
                        @foreach($regions as $r)
                        <option value="{{ $r->id }}" {{ old('region_id',$vehicle->region_id??'')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="available"   {{ old('status',$vehicle->status??'available')=='available'?'selected':'' }}>Tersedia</option>
                        <option value="in_use"       {{ old('status',$vehicle->status??'')=='in_use'?'selected':'' }}>Sedang Digunakan</option>
                        <option value="maintenance" {{ old('status',$vehicle->status??'')=='maintenance'?'selected':'' }}>Maintenance</option>
                        <option value="inactive"    {{ old('status',$vehicle->status??'')=='inactive'?'selected':'' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Interval Service (km)</label>
                    <input type="number" name="service_interval_km" value="{{ old('service_interval_km',$vehicle->service_interval_km??5000) }}"
                           class="form-control" min="1000">
                </div>

                <div class="col-12"><div class="section-divider mt-1">Data Kilometer & Service</div></div>

                <div class="col-md-3">
                    <label class="form-label">KM Saat Ini</label>
                    <div class="input-group">
                        <input type="number" name="current_km" value="{{ old('current_km',$vehicle->current_km??0) }}" class="form-control" min="0" step="0.1">
                        <span class="input-group-text">km</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">KM Service Terakhir</label>
                    <div class="input-group">
                        <input type="number" name="last_service_km" value="{{ old('last_service_km',$vehicle->last_service_km??'') }}" class="form-control" min="0" step="0.1">
                        <span class="input-group-text">km</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tgl Service Terakhir</label>
                    <input type="date" name="last_service_date"
                           value="{{ old('last_service_date', isset($vehicle->last_service_date) ? $vehicle->last_service_date->format('Y-m-d') : '') }}"
                           class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="notes" value="{{ old('notes',$vehicle->notes??'') }}" class="form-control" placeholder="Opsional">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>{{ isset($vehicle)?'Simpan Perubahan':'Tambah Kendaraan' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection