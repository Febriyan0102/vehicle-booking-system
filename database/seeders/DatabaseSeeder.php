<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Region;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ── 1. Regions ── */
        $regions = collect([
            ['name' => 'Kantor Pusat',    'type' => 'head_office',   'location' => 'Jakarta'],
            ['name' => 'Kantor Cabang',   'type' => 'branch_office', 'location' => 'Sulawesi Tengah'],
            ['name' => 'Tambang Site A',  'type' => 'mine_site',     'location' => 'Morowali Utara'],
            ['name' => 'Tambang Site B',  'type' => 'mine_site',     'location' => 'Morowali'],
            ['name' => 'Tambang Site C',  'type' => 'mine_site',     'location' => 'Konawe'],
            ['name' => 'Tambang Site D',  'type' => 'mine_site',     'location' => 'Kolaka'],
            ['name' => 'Tambang Site E',  'type' => 'mine_site',     'location' => 'Kolaka Utara'],
            ['name' => 'Tambang Site F',  'type' => 'mine_site',     'location' => 'Bombana'],
        ]);
        $regions->each(fn($r) => Region::create($r));

        /* ── 2. Users ── */
        $users = [
            ['name' => 'Admin Utama',   'email' => 'admin@nickel.co.id',     'role' => 'admin',    'approver_level' => null, 'region_id' => 1],
            ['name' => 'Budi Santoso',  'email' => 'approver1@nickel.co.id', 'role' => 'approver', 'approver_level' => 1,    'region_id' => 1],
            ['name' => 'Dewi Rahayu',   'email' => 'approver2@nickel.co.id', 'role' => 'approver', 'approver_level' => 1,    'region_id' => 2],
            ['name' => 'Hendra Kusuma', 'email' => 'manager@nickel.co.id',   'role' => 'approver', 'approver_level' => 2,    'region_id' => 1],
            ['name' => 'Siti Aminah',   'email' => 'gm@nickel.co.id',        'role' => 'approver', 'approver_level' => 2,    'region_id' => 2],
        ];
        foreach ($users as $u) {
            User::create(array_merge($u, ['password' => Hash::make('password'), 'is_active' => true]));
        }

        /* ── 3. Vehicles ── */
        $vehicles = [
            ['license_plate'=>'DD 1001 AA','brand'=>'Toyota',    'model'=>'Fortuner',    'year'=>2022,'type'=>'passenger','ownership'=>'company','region_id'=>1,'capacity'=>7,'fuel_type'=>'pertamax','current_km'=>45000,'status'=>'available'],
            ['license_plate'=>'DD 1002 BB','brand'=>'Toyota',    'model'=>'HiAce',       'year'=>2021,'type'=>'passenger','ownership'=>'company','region_id'=>2,'capacity'=>14,'fuel_type'=>'solar',   'current_km'=>62000,'status'=>'available'],
            ['license_plate'=>'DD 1003 CC','brand'=>'Mitsubishi','model'=>'L300',        'year'=>2020,'type'=>'cargo',    'ownership'=>'company','region_id'=>3,'capacity'=>2, 'fuel_type'=>'solar',   'current_km'=>87000,'status'=>'available'],
            ['license_plate'=>'DD 1004 DD','brand'=>'Isuzu',     'model'=>'ELF',         'year'=>2021,'type'=>'cargo',    'ownership'=>'rental', 'region_id'=>4,'capacity'=>2, 'fuel_type'=>'solar',   'current_km'=>38000,'status'=>'available'],
            ['license_plate'=>'DD 1005 EE','brand'=>'Toyota',    'model'=>'Hilux',       'year'=>2023,'type'=>'cargo',    'ownership'=>'company','region_id'=>5,'capacity'=>2, 'fuel_type'=>'solar',   'current_km'=>12000,'status'=>'available'],
            ['license_plate'=>'DD 1006 FF','brand'=>'Mitsubishi','model'=>'Pajero Sport','year'=>2022,'type'=>'passenger','ownership'=>'company','region_id'=>6,'capacity'=>7, 'fuel_type'=>'solar',   'current_km'=>29000,'status'=>'available'],
            ['license_plate'=>'DD 1007 GG','brand'=>'Toyota',    'model'=>'Land Cruiser','year'=>2021,'type'=>'passenger','ownership'=>'company','region_id'=>7,'capacity'=>8, 'fuel_type'=>'solar',   'current_km'=>53000,'status'=>'maintenance'],
            ['license_plate'=>'DD 1008 HH','brand'=>'Hino',      'model'=>'Dutro',       'year'=>2019,'type'=>'cargo',    'ownership'=>'rental', 'region_id'=>8,'capacity'=>2, 'fuel_type'=>'solar',   'current_km'=>95000,'status'=>'available'],
        ];
        foreach ($vehicles as $v) {
            Vehicle::create(array_merge($v, [
                'last_service_date' => Carbon::now()->subMonths(rand(1, 4))->format('Y-m-d'),
                'last_service_km'   => $v['current_km'] - rand(500, 4000),
                'service_interval_km' => 5000,
            ]));
        }

        /* ── 4. Drivers ── */
        $drivers = [
            ['name'=>'Ahmad Yani',    'license_number'=>'SIM-001','license_type'=>'B1','license_expiry'=>'2026-12-31','phone'=>'081234567890','region_id'=>1,'status'=>'available'],
            ['name'=>'Rudi Hartono',  'license_number'=>'SIM-002','license_type'=>'B2','license_expiry'=>'2025-08-15','phone'=>'081234567891','region_id'=>2,'status'=>'available'],
            ['name'=>'Irwan Setiawan','license_number'=>'SIM-003','license_type'=>'B1','license_expiry'=>'2026-03-20','phone'=>'081234567892','region_id'=>3,'status'=>'available'],
            ['name'=>'Gunawan Putra', 'license_number'=>'SIM-004','license_type'=>'B2','license_expiry'=>'2024-11-01','phone'=>'081234567893','region_id'=>4,'status'=>'available'],
            ['name'=>'Faisal Rahman', 'license_number'=>'SIM-005','license_type'=>'B1','license_expiry'=>'2027-01-10','phone'=>'081234567894','region_id'=>5,'status'=>'available'],
            ['name'=>'Dian Pratama',  'license_number'=>'SIM-006','license_type'=>'B2','license_expiry'=>'2026-06-30','phone'=>'081234567895','region_id'=>6,'status'=>'available'],
        ];
        foreach ($drivers as $d) Driver::create($d);

        /* ── 5. Sample Bookings ── */
        $statuses = ['approved', 'approved', 'rejected', 'waiting_approval_1', 'waiting_approval_2', 'completed'];
        foreach (range(1, 12) as $i) {
            $dep    = Carbon::now()->subDays(rand(1, 60))->setHour(rand(7, 10));
            $ret    = (clone $dep)->addDays(rand(1, 3));
            $status = $statuses[array_rand($statuses)];
            Booking::create([
                'booking_code'       => 'BK-' . date('Ymd', strtotime($dep)) . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id'            => 1,
                'vehicle_id'         => rand(1, 6),
                'driver_id'          => rand(1, 6),
                'approver1_id'       => 2,
                'approver2_id'       => 4,
                'region_id'          => rand(1, 8),
                'destination'        => ['Tambang Site A', 'Tambang Site B', 'Gudang Pusat', 'Workshop', 'Pelabuhan'][ rand(0,4) ],
                'purpose'            => ['Inspeksi lapangan', 'Pengiriman peralatan', 'Rapat koordinasi', 'Survey lokasi', 'Mobilisasi tim'][ rand(0,4) ],
                'departure_datetime' => $dep,
                'return_datetime'    => $ret,
                'passenger_count'    => rand(1, 6),
                'status'             => $status,
                'approved1_at'       => in_array($status, ['waiting_approval_2','approved','completed','rejected']) ? (clone $dep)->subDays(1) : null,
                'approved2_at'       => in_array($status, ['approved','completed'])  ? (clone $dep)->subHours(12) : null,
                'rejection_reason'   => $status === 'rejected' ? 'Kendaraan tidak tersedia pada tanggal tersebut.' : null,
                'start_km'           => $status === 'completed' ? rand(10000, 50000) : null,
                'end_km'             => $status === 'completed' ? rand(50001, 60000) : null,
                'fuel_used'          => $status === 'completed' ? rand(20, 80) : null,
                'fuel_cost'          => $status === 'completed' ? rand(200000, 800000) : null,
            ]);
        }
    }
}