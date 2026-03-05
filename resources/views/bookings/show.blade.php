@extends('layouts.app')
@section('title','Detail Booking')
@section('page-title','Detail Booking')

@section('content')
<div class="row g-3">
    {{-- Main --}}
    <div class="col-12 col-xl-8">

        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $booking->booking_code }}</h5>
                        <div class="text-muted" style="font-size:.83rem">
                            Dibuat oleh <strong>{{ $booking->user->name }}</strong>
                            · {{ $booking->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        {!! $booking->status_badge !!}
                        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header py-3 px-4"><i class="bi bi-geo-alt me-2 text-primary"></i>Detail Perjalanan</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6"><div class="text-muted small mb-1">Region</div><div class="fw-semibold">{{ $booking->region->name }}</div></div>
                    <div class="col-sm-6"><div class="text-muted small mb-1">Tujuan</div><div class="fw-semibold">{{ $booking->destination }}</div></div>
                    <div class="col-12"><div class="text-muted small mb-1">Keperluan</div><div class="fw-semibold">{{ $booking->purpose }}</div></div>
                    <div class="col-sm-4"><div class="text-muted small mb-1">Waktu Berangkat</div><div class="fw-semibold">{{ $booking->departure_datetime->format('d M Y, H:i') }}</div></div>
                    <div class="col-sm-4"><div class="text-muted small mb-1">Estimasi Kembali</div><div class="fw-semibold">{{ $booking->return_datetime->format('d M Y, H:i') }}</div></div>
                    <div class="col-sm-4"><div class="text-muted small mb-1">Jumlah Penumpang</div><div class="fw-semibold">{{ $booking->passenger_count }} orang</div></div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header py-3 px-4"><i class="bi bi-car-front me-2 text-primary"></i>Kendaraan & Driver</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex gap-3 align-items-center h-100">
                            <div class="rounded-circle text-white d-grid flex-shrink-0"
                                 style="width:44px;height:44px;display:grid;place-items:center;background:#1e3a5f">
                                <i class="bi bi-truck fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</div>
                                <div class="text-muted small">{{ $booking->vehicle->license_plate }}</div>
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    <span class="badge {{ $booking->vehicle->type==='passenger'?'bg-info text-dark':'bg-warning text-dark' }}">
                                        {{ $booking->vehicle->type==='passenger'?'Angkutan Orang':'Angkutan Barang' }}
                                    </span>
                                    <span class="badge bg-secondary">{{ ucfirst($booking->vehicle->ownership) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex gap-3 align-items-center h-100">
                            <div class="rounded-circle text-white d-grid flex-shrink-0"
                                 style="width:44px;height:44px;display:grid;place-items:center;background:#2d5a9e">
                                <i class="bi bi-person-badge fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $booking->driver->name }}</div>
                                <div class="text-muted small">{{ $booking->driver->phone }}</div>
                                <span class="badge bg-light text-dark border mt-1">SIM {{ $booking->driver->license_type }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($booking->status === 'completed' && $booking->start_km)
        <div class="card mb-3">
            <div class="card-header py-3 px-4"><i class="bi bi-speedometer me-2 text-primary"></i>Realisasi Perjalanan</div>
            <div class="card-body p-4">
                <div class="row g-3 text-center">
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-3">
                            <div class="fs-5 fw-bold text-primary">{{ number_format($booking->start_km,0,',','.') }}</div>
                            <div class="small text-muted">KM Awal</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-3">
                            <div class="fs-5 fw-bold text-primary">{{ number_format($booking->end_km,0,',','.') }}</div>
                            <div class="small text-muted">KM Akhir</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-3">
                            <div class="fs-5 fw-bold text-warning">{{ $booking->fuel_used ?? '—' }}</div>
                            <div class="small text-muted">BBM (Liter)</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 bg-light rounded-3">
                            <div class="fs-5 fw-bold text-success">Rp {{ $booking->fuel_cost ? number_format($booking->fuel_cost,0,',','.') : '—' }}</div>
                            <div class="small text-muted">Biaya BBM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($booking->status === 'rejected' && $booking->rejection_reason)
        <div class="alert alert-danger d-flex gap-2">
            <i class="bi bi-x-circle-fill flex-shrink-0 fs-5 mt-1"></i>
            <div><div class="fw-semibold mb-1">Alasan Penolakan</div>{{ $booking->rejection_reason }}</div>
        </div>
        @endif
    </div>

    {{-- Sidebar: Timeline + Action --}}
    <div class="col-12 col-xl-4">

        <div class="card mb-3">
            <div class="card-header py-3 px-4"><i class="bi bi-diagram-3 me-2 text-primary"></i>Alur Persetujuan</div>
            <div class="card-body p-4">
                @php
                $timeline = [
                    ['label'=>'Booking Dibuat','icon'=>'plus-circle','done'=>true,'date'=>$booking->created_at,'by'=>$booking->user->name,'notes'=>null,'active'=>false],
                    ['label'=>'Approval Level 1','icon'=>'person-check','done'=>in_array($booking->status,['waiting_approval_2','approved','in_progress','completed','rejected'])&&$booking->approved1_at,'date'=>$booking->approved1_at,'by'=>$booking->approver1->name,'notes'=>$booking->approver1_notes,'active'=>$booking->status==='waiting_approval_1'],
                    ['label'=>'Approval Level 2','icon'=>'shield-check','done'=>in_array($booking->status,['approved','in_progress','completed']),'date'=>$booking->approved2_at,'by'=>$booking->approver2->name,'notes'=>$booking->approver2_notes,'active'=>$booking->status==='waiting_approval_2'],
                    ['label'=>'Booking Disetujui','icon'=>'check-circle','done'=>in_array($booking->status,['approved','in_progress','completed']),'date'=>$booking->approved2_at,'by'=>null,'notes'=>null,'active'=>false],
                ];
                @endphp

                <div class="position-relative ps-4" style="border-left:2px solid #e2e8f0">
                    @foreach($timeline as $i => $step)
                    <div class="position-relative mb-{{ $loop->last?'0':'4' }}">
                        <div class="position-absolute rounded-circle d-grid text-white"
                             style="width:28px;height:28px;left:-43px;top:0;font-size:.75rem;display:grid;place-items:center;
                                    background:{{ ($step['done'])?'#16a34a':(($step['active'])?'#f0a500':'#e2e8f0') }};
                                    color:{{ ($step['done']||$step['active'])?'#fff':'#94a3b8' }}">
                            @if($step['done'])<i class="bi bi-check-lg"></i>
                            @elseif($step['active'])<i class="bi bi-hourglass-split"></i>
                            @else{{ $i+1 }}@endif
                        </div>
                        <div class="ps-1">
                            <div class="fw-semibold" style="font-size:.85rem">{{ $step['label'] }}</div>
                            @if($step['by'])<div class="text-muted" style="font-size:.75rem">{{ $step['by'] }}</div>@endif
                            @if($step['date'])<div class="text-muted" style="font-size:.7rem">{{ \Carbon\Carbon::parse($step['date'])->format('d M Y, H:i') }}</div>@endif
                            @if($step['notes'])<div class="mt-1 p-2 bg-light rounded" style="font-size:.75rem"><i class="bi bi-chat-text me-1"></i>{{ $step['notes'] }}</div>@endif
                            @if($step['active'])<span class="badge bg-warning text-dark mt-1" style="font-size:.65rem"><i class="bi bi-clock me-1"></i>Menunggu</span>@endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if(auth()->user()->isApprover() && $booking->canBeActedOn(auth()->user()))
        <div class="card border-warning">
            <div class="card-header py-3 px-4 bg-warning bg-opacity-10">
                <i class="bi bi-shield-check me-2 text-warning"></i>
                <span class="fw-semibold">Tindakan Approval Level {{ auth()->user()->approver_level }}</span>
            </div>
            <div class="card-body p-4">
                <form id="approvalForm" action="{{ route('bookings.approval', $booking) }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" id="actionInput">
                    <div class="mb-3">
                        <label class="form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea name="notes" rows="3" class="form-control form-control-sm"
                                  placeholder="Tambahkan catatan persetujuan..."></textarea>
                    </div>
                    <div id="rejectWrap" class="mb-3 d-none">
                        <label class="form-label text-danger">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="reason" id="rejectReason" rows="3"
                                  class="form-control form-control-sm border-danger"
                                  placeholder="Jelaskan alasan penolakan secara jelas..."></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success" onclick="doApprove()">
                            <i class="bi bi-check-circle me-1"></i>Setujui Booking
                        </button>
                        <button type="button" class="btn btn-outline-danger" id="toggleRejectBtn" onclick="toggleReject()">
                            <i class="bi bi-x-circle me-1"></i>Tolak Booking
                        </button>
                        <button type="button" class="btn btn-danger d-none" id="confirmRejectBtn" onclick="doReject()">
                            <i class="bi bi-exclamation-triangle me-1"></i>Konfirmasi Penolakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function doApprove() {
    if (!confirm('Setujui booking ini?')) return;
    document.getElementById('actionInput').value = 'approve';
    document.getElementById('approvalForm').submit();
}
function toggleReject() {
    document.getElementById('rejectWrap').classList.toggle('d-none');
    document.getElementById('confirmRejectBtn').classList.toggle('d-none');
}
function doReject() {
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) { alert('Alasan penolakan wajib diisi.'); return; }
    if (!confirm('Tolak booking ini?')) return;
    document.getElementById('actionInput').value = 'reject';
    document.getElementById('approvalForm').submit();
}
</script>
@endpush