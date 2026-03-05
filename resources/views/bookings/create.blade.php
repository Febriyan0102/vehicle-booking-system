@extends('layouts.app')
@section('title','Buat Booking')
@section('page-title','Buat Booking Kendaraan')

@section('content')

<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <span>
                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                        Form Pemesanan Kendaraan
                    </span>
                    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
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

                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">

                            {{-- Kendaraan & Driver --}}
                            <div class="col-12">
                                <div class="fw-semibold border-bottom pb-2">
                                    <i class="bi bi-car-front me-1"></i>
                                    Kendaraan & Driver
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Kendaraan <span class="text-danger">*</span></label>
                                <select name="vehicle_id"
                                        class="form-select select2 @error('vehicle_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach($vehicles->groupBy(fn($v) => $v->region->name) as $rgn => $grp)
                                        <optgroup label="{{ $rgn }}">
                                            @foreach($grp as $v)
                                                <option value="{{ $v->id }}" {{ old('vehicle_id')==$v->id?'selected':'' }}>
                                                    {{ $v->brand }} {{ $v->model }} — {{ $v->license_plate }}
                                                    ({{ $v->type==='passenger'?'Orang':'Barang' }},
                                                    {{ $v->capacity }} seat,
                                                    {{ strtoupper($v->fuel_type) }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('vehicle_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Driver <span class="text-danger">*</span></label>
                                <select name="driver_id"
                                        class="form-select select2 @error('driver_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Driver --</option>
                                    @foreach($drivers as $d)
                                        <option value="{{ $d->id }}" {{ old('driver_id')==$d->id?'selected':'' }}>
                                            {{ $d->name }} — SIM {{ $d->license_type }}
                                            ({{ $d->region->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Informasi Perjalanan --}}
                            <div class="col-12 mt-3">
                                <div class="fw-semibold border-bottom pb-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    Informasi Perjalanan
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label">Region <span class="text-danger">*</span></label>
                                <select name="region_id"
                                        class="form-select select2 @error('region_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Region --</option>
                                    @foreach($regions as $r)
                                        <option value="{{ $r->id }}" {{ old('region_id')==$r->id?'selected':'' }}>
                                            {{ $r->name }} ({{ $r->type_label }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 col-md-5">
                                <label class="form-label">Tujuan <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="destination"
                                       value="{{ old('destination') }}"
                                       class="form-control @error('destination') is-invalid @enderror"
                                       required>
                                @error('destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label">Jumlah Penumpang <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="passenger_count"
                                       value="{{ old('passenger_count',1) }}"
                                       class="form-control @error('passenger_count') is-invalid @enderror"
                                       min="1"
                                       max="50"
                                       required>
                                @error('passenger_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Keperluan / Tujuan Perjalanan</label>
                                <textarea name="purpose"
                                          rows="2"
                                          class="form-control @error('purpose') is-invalid @enderror"
                                          required>{{ old('purpose') }}</textarea>
                                @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Waktu Berangkat</label>
                                <input type="datetime-local"
                                       name="departure_datetime"
                                       value="{{ old('departure_datetime') }}"
                                       class="form-control"
                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                       required>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Estimasi Waktu Kembali</label>
                                <input type="datetime-local"
                                       name="return_datetime"
                                       value="{{ old('return_datetime') }}"
                                       class="form-control"
                                       required>
                            </div>

                            {{-- Approver --}}
                            <div class="col-12 mt-3">
                                <div class="fw-semibold border-bottom pb-2">
                                    <i class="bi bi-person-check me-1"></i>
                                    Approver
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Approver Level 1</label>
                                <select name="approver1_id"
                                        class="form-select select2"
                                        required>
                                    <option value="">-- Pilih Approver L1 --</option>
                                    @foreach($approversL1 as $a)
                                        <option value="{{ $a->id }}" {{ old('approver1_id')==$a->id?'selected':'' }}>
                                            {{ $a->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Approver Level 2</label>
                                <select name="approver2_id"
                                        class="form-select select2"
                                        required>
                                    <option value="">-- Pilih Approver L2 --</option>
                                    @foreach($approversL2 as $a)
                                        <option value="{{ $a->id }}" {{ old('approver2_id')==$a->id?'selected':'' }}>
                                            {{ $a->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2 mt-3 flex-column flex-md-row">
                                <a href="{{ route('bookings.index') }}"
                                   class="btn btn-outline-secondary w-100 w-md-auto">
                                   Batal
                                </a>

                                <button type="submit"
                                        class="btn btn-primary w-100 w-md-auto">
                                    <i class="bi bi-send me-1"></i>
                                    Kirim Booking
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SELECT2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        width: '100%',
        dropdownAutoWidth: true
    });
});
</script>

@endsection