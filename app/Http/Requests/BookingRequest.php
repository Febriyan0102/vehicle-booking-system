<?php

namespace App\Http\Requests;

use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id'         => 'required|exists:vehicles,id',
            'driver_id'          => 'required|exists:drivers,id',
            'approver1_id'       => 'required|exists:users,id|different:approver2_id',
            'approver2_id'       => 'required|exists:users,id',
            'region_id'          => 'required|exists:regions,id',
            'destination'        => 'required|string|max:255',
            'purpose'            => 'required|string|max:1000',
            'departure_datetime' => 'required|date|after_or_equal:now',
            'return_datetime'    => 'required|date|after:departure_datetime',
            'passenger_count'    => 'required|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required'              => 'Kendaraan wajib dipilih.',
            'driver_id.required'               => 'Driver wajib dipilih.',
            'approver1_id.required'            => 'Approver Level 1 wajib dipilih.',
            'approver2_id.required'            => 'Approver Level 2 wajib dipilih.',
            'approver1_id.different'           => 'Approver L1 dan L2 tidak boleh sama.',
            'region_id.required'               => 'Region wajib dipilih.',
            'destination.required'             => 'Tujuan perjalanan wajib diisi.',
            'purpose.required'                 => 'Keperluan perjalanan wajib diisi.',
            'departure_datetime.after_or_equal'=> 'Waktu berangkat tidak boleh di masa lampau.',
            'return_datetime.after'            => 'Waktu kembali harus setelah waktu berangkat.',
            'passenger_count.required'         => 'Jumlah penumpang wajib diisi.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($vehicle = Vehicle::find($this->vehicle_id)) {
                if ($vehicle->status !== 'available') {
                    $v->errors()->add('vehicle_id', 'Kendaraan sedang tidak tersedia (status: ' . $vehicle->status . ').');
                }
            }
            if ($driver = Driver::find($this->driver_id)) {
                if ($driver->status !== 'available') {
                    $v->errors()->add('driver_id', 'Driver sedang tidak tersedia (status: ' . $driver->status . ').');
                }
                if ($driver->isLicenseExpired()) {
                    $v->errors()->add('driver_id', 'SIM driver sudah kadaluarsa. Pilih driver lain.');
                }
            }
            if ($app1 = User::find($this->approver1_id)) {
                if ($app1->approver_level !== 1) {
                    $v->errors()->add('approver1_id', 'Pengguna ini bukan Approver Level 1.');
                }
            }
            if ($app2 = User::find($this->approver2_id)) {
                if ($app2->approver_level !== 2) {
                    $v->errors()->add('approver2_id', 'Pengguna ini bukan Approver Level 2.');
                }
            }
        });
    }
}