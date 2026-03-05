@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')

{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-blue h-100">
            <div class="fs-3 fw-bold">{{ $summary['total_vehicles'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Total Kendaraan</div>
            <i class="bi bi-car-front sc-icon"></i>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-green h-100">
            <div class="fs-3 fw-bold">{{ $summary['available_vehicles'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Kendaraan Tersedia</div>
            <i class="bi bi-check-circle sc-icon"></i>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-teal h-100">
            <div class="fs-3 fw-bold">{{ $summary['total_drivers'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Total Driver</div>
            <i class="bi bi-person-badge sc-icon"></i>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-orange h-100">
            <div class="fs-3 fw-bold">{{ $summary['available_drivers'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Driver Tersedia</div>
            <i class="bi bi-person-check sc-icon"></i>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-purple h-100">
            <div class="fs-3 fw-bold">{{ $summary['total_bookings'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Total Booking</div>
            <i class="bi bi-calendar2-check sc-icon"></i>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card sc-red h-100">
            <div class="fs-3 fw-bold">{{ $summary['pending_approvals'] }}</div>
            <div style="font-size:.78rem;opacity:.8">Pending Approval</div>
            <i class="bi bi-hourglass-split sc-icon"></i>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    {{-- Monthly Chart --}}
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-bar-chart me-2 text-primary"></i>Pemakaian Kendaraan per Bulan</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:.7rem">12 Bulan Terakhir</span>
            </div>
            <div class="card-body p-3 p-md-4">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Status Donut --}}
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header py-3 px-4">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Status Booking
            </div>
            <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                <div style="max-width:200px;width:100%">
                    <canvas id="statusChart"></canvas>
                </div>
                <div id="status-legend" class="w-100 mt-3" style="font-size:.78rem"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Top Vehicles --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3 px-4">
                <i class="bi bi-trophy me-2 text-warning"></i>Kendaraan Paling Sering Digunakan
            </div>
            <div class="card-body p-4">
                @forelse($topVehicles as $i => $item)
                <div class="d-flex align-items-center gap-3 mb-3 {{ $loop->last ? '' : '' }}">
                    <div class="rounded-circle d-grid text-white fw-bold flex-shrink-0"
                         style="width:32px;height:32px;display:grid;place-items:center;font-size:.78rem;
                                background:{{ ['#1e3a5f','#2d5a9e','#f0a500','#198754','#dc3545'][$i] ?? '#6c757d' }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-grow-1" style="min-width:0">
                        <div class="fw-semibold text-truncate" style="font-size:.85rem">
                            {{ $item->vehicle->brand }} {{ $item->vehicle->model }}
                        </div>
                        <div class="text-muted" style="font-size:.72rem">{{ $item->vehicle->license_plate }}</div>
                        <div class="progress mt-1" style="height:4px">
                            @php $pct = $topVehicles->first()->usage_count > 0 ? round($item->usage_count / $topVehicles->first()->usage_count * 100) : 0; @endphp
                            <div class="progress-bar" style="width:{{ $pct }}%;background:{{ ['#1e3a5f','#2d5a9e','#f0a500','#198754','#dc3545'][$i] ?? '#6c757d' }}"></div>
                        </div>
                    </div>
                    <span class="badge bg-primary flex-shrink-0">{{ $item->usage_count }}x</span>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-car-front fs-1 d-block mb-2 opacity-25"></i>Belum ada data
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Alerts: Service & SIM --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3 px-4">
                <i class="bi bi-exclamation-triangle me-2 text-warning"></i>Peringatan & Notifikasi
            </div>
            <div class="card-body p-4">
                @if($needService > 0)
                <div class="alert alert-warning d-flex gap-2 align-items-start py-2">
                    <i class="bi bi-tools flex-shrink-0 mt-1"></i>
                    <div>
                        <strong>{{ $needService }} kendaraan</strong> memerlukan service segera.
                        <a href="{{ route('vehicles.index') }}" class="alert-link">Lihat detail →</a>
                    </div>
                </div>
                @endif

                @if($expiringDrivers->isNotEmpty())
                <div class="mb-2 section-divider">SIM Segera Kadaluarsa / Kadaluarsa</div>
                @foreach($expiringDrivers->take(5) as $d)
                <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded {{ $d->isLicenseExpired() ? 'bg-danger bg-opacity-10' : 'bg-warning bg-opacity-10' }}">
                    <i class="bi bi-person-badge {{ $d->isLicenseExpired() ? 'text-danger' : 'text-warning' }} flex-shrink-0"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold" style="font-size:.83rem">{{ $d->name }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ $d->region->name }} • Exp: {{ $d->license_expiry->format('d M Y') }}</div>
                    </div>
                    {!! $d->license_status !!}
                </div>
                @endforeach
                @else
                <div class="text-center text-muted py-3">
                    <i class="bi bi-shield-check fs-2 d-block mb-1 text-success opacity-50"></i>
                    <div style="font-size:.83rem">Semua SIM driver masih aktif</div>
                </div>
                @endif

                @if($summary['pending_approvals'] > 0)
                <div class="alert alert-info d-flex gap-2 align-items-center mt-3 py-2">
                    <i class="bi bi-bell-fill flex-shrink-0"></i>
                    <div>
                        <strong>{{ $summary['pending_approvals'] }} booking</strong> menunggu persetujuan.
                        <a href="{{ route('bookings.index', ['status'=>'waiting_approval_1']) }}" class="alert-link">Proses →</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const md = @json($monthlyData);

new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: md.map(d => months[d.month-1] + ' ' + String(d.year).slice(2)),
        datasets: [{
            label: 'Jumlah Booking',
            data: md.map(d => d.total),
            backgroundColor: 'rgba(30,58,95,.75)',
            borderRadius: 6, borderSkipped: false,
            hoverBackgroundColor: '#2d5a9e',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: '#f0f4f8' } },
            x: { ticks: { font: { size: 11 } }, grid: { display: false } }
        }
    }
});

const sc = @json($statusCounts);
const slabels = { waiting_approval_1:'Tunggu L1', waiting_approval_2:'Tunggu L2', approved:'Disetujui', rejected:'Ditolak', in_progress:'Perjalanan', completed:'Selesai', cancelled:'Dibatalkan' };
const scolors = ['#f59e0b','#0ea5e9','#16a34a','#dc2626','#2563eb','#64748b','#374151'];
const keys = Object.keys(sc), vals = Object.values(sc);

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: keys.map(k => slabels[k] || k),
        datasets: [{ data: vals, backgroundColor: scolors.slice(0, keys.length), borderWidth: 2, borderColor: '#fff' }]
    },
    options: {
        responsive: true, maintainAspectRatio: true, cutout: '68%',
        plugins: { legend: { display: false } }
    }
});

const leg = document.getElementById('status-legend');
keys.forEach((k, i) => {
    leg.innerHTML += `<div class="d-flex justify-content-between align-items-center mb-1">
        <div class="d-flex align-items-center gap-2">
            <span style="width:10px;height:10px;border-radius:50%;background:${scolors[i]};display:inline-block;flex-shrink:0"></span>
            <span>${slabels[k]||k}</span>
        </div><strong>${vals[i]}</strong></div>`;
});
</script>
@endpush