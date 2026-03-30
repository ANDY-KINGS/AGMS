<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\Customer;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'customer_id' => 1,
                'registration_number' => 'KAB 123A',
                'make' => 'Toyota',
                'model' => 'Corolla',
                'category' => 'Car',
                'chassis_number' => 'JTDBU4EE3B9123456',
                'current_mileage' => 45000,
            ],
            [
                'customer_id' => 1,
                'registration_number' => 'KBC 456B',
                'make' => 'Toyota',
                'model' => 'Hilux',
                'category' => 'Truck',
                'chassis_number' => 'MR0HA8CD300123456',
                'current_mileage' => 78000,
            ],
            [
                'customer_id' => 2,
                'registration_number' => 'KCD 789C',
                'make' => 'Nissan',
                'model' => 'X-Trail',
                'category' => 'Car',
                'chassis_number' => 'SJNBFAP11U0123456',
                'current_mileage' => 32000,
            ],
            [
                'customer_id' => 3,
                'registration_number' => 'KDE 012D',
                'make' => 'Mazda',
                'model' => 'CX-5',
                'category' => 'Car',
                'chassis_number' => 'JM3KE4DY9G0123456',
                'current_mileage' => 56000,
            ],
            [
                'customer_id' => 3,
                'registration_number' => 'KEF 345E',
                'make' => 'Isuzu',
                'model' => 'D-Max',
                'category' => 'Mini Truck',
                'chassis_number' => 'MPATFS85HJD123456',
                'current_mileage' => 92000,
            ],
            [
                'customer_id' => 4,
                'registration_number' => 'KFG 678F',
                'make' => 'Subaru',
                'model' => 'Forester',
                'category' => 'Car',
                'chassis_number' => 'JF2SJAEC3FH123456',
                'current_mileage' => 41000,
            ],
            [
                'customer_id' => 4,
                'registration_number' => 'KGH 901G',
                'make' => 'Toyota',
                'model' => 'Hiace',
                'category' => 'Van',
                'chassis_number' => 'JTFSX22P300123456',
                'current_mileage' => 125000,
            ],
            [
                'customer_id' => 5,
                'registration_number' => 'KHI 234H',
                'make' => 'Mitsubishi',
                'model' => 'L200',
                'category' => 'Truck',
                'chassis_number' => 'MMAKYD801CH123456',
                'current_mileage' => 67000,
            ],
            [
                'customer_id' => 5,
                'registration_number' => 'KIJ 567I',
                'make' => 'Volkswagen',
                'model' => 'Transporter',
                'category' => 'Van',
                'chassis_number' => 'WV2ZZZ7HZJH123456',
                'current_mileage' => 89000,
            ],
            [
                'customer_id' => 2,
                'registration_number' => 'KJK 890J',
                'make' => 'Mercedes-Benz',
                'model' => 'Actros',
                'category' => 'Trailer',
                'chassis_number' => 'WDB9340331L123456',
                'current_mileage' => 156000,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
