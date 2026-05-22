<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Driver;
use App\Models\CostCenter;
use App\Models\Vehicle;
use App\Models\SparePart;
use App\Models\Maintenance;
use App\Models\OilChange;
use App\Models\CarWash;

class FleetDemoSeeder extends Seeder
{
    public function run()
    {
        // Users
        User::insert([
            ['name' => 'Admin', 'email' => 'admin@fleet.com', 'password' => Hash::make('123456')],
            ['name' => 'Manager', 'email' => 'manager@fleet.com', 'password' => Hash::make('123456')],
        ]);

        // Drivers
        Driver::insert([
            ['name' => 'محمد علي', 'license_number' => 'DR001', 'phone' => '0500000001'],
            ['name' => 'أحمد حسن', 'license_number' => 'DR002', 'phone' => '0500000002'],
            ['name' => 'سعيد سالم', 'license_number' => 'DR003', 'phone' => '0500000003'],
            ['name' => 'خالد يوسف', 'license_number' => 'DR004', 'phone' => '0500000004'],
        ]);

        // Cost Centers
        CostCenter::insert([
            ['name' => 'الإدارة العامة', 'code' => 'CC001', 'description' => 'General Management'],
            ['name' => 'الصيانة', 'code' => 'CC002', 'description' => 'Maintenance Dept'],
            ['name' => 'التشغيل', 'code' => 'CC003', 'description' => 'Operations Dept'],
        ]);

        // Vehicles
        Vehicle::insert([
            [
                'plate_number' => 'ABC-1234',
                'model' => 'Toyota Hilux',
                'year' => 2020,
                'chassis_number' => 'CHS001',
                'license_number' => 'LIC001',
                'license_expiry_date' => '2026-01-01',
                'current_mileage' => 150000,
                'purchase_date' => '2020-05-01',
                'status' => 'active',
                'driver_id' => 1,
                'cost_center_id' => 1,
            ],
            [
                'plate_number' => 'XYZ-5678',
                'model' => 'Nissan Patrol',
                'year' => 2019,
                'chassis_number' => 'CHS002',
                'license_number' => 'LIC002',
                'license_expiry_date' => '2025-12-01',
                'current_mileage' => 180000,
                'purchase_date' => '2019-03-10',
                'status' => 'inactive', // تم إصلاحها
                'driver_id' => 2,
                'cost_center_id' => 2,
            ],
            [
                'plate_number' => 'KSA-9988',
                'model' => 'Hyundai Elantra',
                'year' => 2021,
                'chassis_number' => 'CHS003',
                'license_number' => 'LIC003',
                'license_expiry_date' => '2027-03-15',
                'current_mileage' => 90000,
                'purchase_date' => '2021-07-20',
                'status' => 'active',
                'driver_id' => 3,
                'cost_center_id' => 3,
            ],
        ]);

        // Spare Parts
        SparePart::insert([
            ['name' => 'فلتر زيت', 'quantity' => 50, 'unit_price' => 25],
            ['name' => 'فلتر هواء', 'quantity' => 30, 'unit_price' => 40],
            ['name' => 'زيت محرك', 'quantity' => 100, 'unit_price' => 20],
            ['name' => 'بواجي', 'quantity' => 20, 'unit_price' => 60],
        ]);

        // Maintenances
        Maintenance::insert([
            [
                'vehicle_id' => 1,
                'status' => 'open', // بدل pending
                'type' => 'internal',
                'problem_description' => 'صوت في المحرك',
                'requested_at' => now(),
            ],
            [
                'vehicle_id' => 2,
                'status' => 'in_progress', // صحيحة
                'type' => 'external',
                'problem_description' => 'تغيير كفرات',
                'requested_at' => now(),
            ],
            [
                'vehicle_id' => 3,
                'status' => 'closed', // بدل completed
                'type' => 'internal',
                'problem_description' => 'تغيير فحمات',
                'requested_at' => now(),
            ],
        ]);

        // Oil Changes
OilChange::insert([
    [
        'vehicle_id' => 1,
        'date' => now()->toDateString(),
        'mileage_at_change' => 150000,
        'oil_type' => '5W-30',
        'filter_changed' => true,
        'cost' => 120,
        'notes' => 'تغيير زيت مع فلتر'
    ],
    [
        'vehicle_id' => 2,
        'date' => now()->toDateString(),
        'mileage_at_change' => 180000,
        'oil_type' => '10W-40',
        'filter_changed' => false,
        'cost' => 90,
        'notes' => 'تغيير زيت فقط'
    ],
]);


       // Car Washes
CarWash::insert([
    [
        'vehicle_id' => 1,
        'date' => now()->toDateString(),
        'type' => 'manual',
        'cost' => 25,
        'notes' => 'غسيل يدوي'
    ],
    [
        'vehicle_id' => 2,
        'date' => now()->toDateString(),
        'type' => 'automatic',
        'cost' => 30,
        'notes' => 'غسيل آلي'
    ],
    [
        'vehicle_id' => 3,
        'date' => now()->toDateString(),
        'type' => 'internal',
        'cost' => 20,
        'notes' => 'تنظيف داخلي'
    ],
]);

    }
}
