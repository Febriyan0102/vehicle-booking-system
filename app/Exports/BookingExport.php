<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    private int $no = 0;

    public function __construct(private readonly array $filters = []) {}

    public function title(): string { return 'Laporan Booking'; }

    public function query()
    {
        $q = Booking::with(['user','vehicle','driver','region','approver1','approver2']);
        if (!empty($this->filters['date_from'])) $q->whereDate('departure_datetime', '>=', $this->filters['date_from']);
        if (!empty($this->filters['date_to']))   $q->whereDate('departure_datetime', '<=', $this->filters['date_to']);
        if (!empty($this->filters['status']))    $q->where('status',    $this->filters['status']);
        if (!empty($this->filters['region_id'])) $q->where('region_id', $this->filters['region_id']);
        return $q->orderByDesc('departure_datetime');
    }

    public function headings(): array
    {
        return [
            'No','Kode Booking','Tanggal Dibuat','Pemohon','Kendaraan','No. Polisi','Jenis',
            'Driver','Region','Tujuan','Keperluan',
            'Tgl Berangkat','Tgl Kembali','Jml Penumpang','Status',
            'Approver 1','Tgl Approve 1','Catatan A1',
            'Approver 2','Tgl Approve 2','Catatan A2',
            'Alasan Tolak','KM Awal','KM Akhir','BBM (L)','Biaya BBM (Rp)',
        ];
    }

    public function map($b): array
    {
        return [
            ++$this->no,
            $b->booking_code,
            $b->created_at->format('d/m/Y H:i'),
            $b->user->name,
            "{$b->vehicle->brand} {$b->vehicle->model}",
            $b->vehicle->license_plate,
            $b->vehicle->type === 'passenger' ? 'Angkutan Orang' : 'Angkutan Barang',
            $b->driver->name,
            $b->region->name,
            $b->destination,
            $b->purpose,
            $b->departure_datetime->format('d/m/Y H:i'),
            $b->return_datetime->format('d/m/Y H:i'),
            $b->passenger_count,
            strtoupper(str_replace('_', ' ', $b->status)),
            $b->approver1->name,
            $b->approved1_at?->format('d/m/Y H:i') ?? '-',
            $b->approver1_notes ?? '-',
            $b->approver2->name,
            $b->approved2_at?->format('d/m/Y H:i') ?? '-',
            $b->approver2_notes ?? '-',
            $b->rejection_reason ?? '-',
            $b->start_km        ?? '-',
            $b->end_km          ?? '-',
            $b->fuel_used       ?? '-',
            $b->fuel_cost       ? number_format($b->fuel_cost, 0, ',', '.') : '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a5f']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }
}