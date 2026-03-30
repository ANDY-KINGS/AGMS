<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceChecklist;
use App\Models\Repair;
use App\Models\Part;
use App\Models\Payment;
use Carbon\Carbon;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'vehicle_id' => 1,
                'user_id' => 2,
                'service_type' => 'Regular',
                'driver_name' => 'John Kamau',
                'driver_phone' => '0712345678',
                'driver_email' => 'john.kamau@email.com',
                'current_mileage' => 45000,
                'status' => 'Closed',
                'service_bay_number' => 1,
                'service_notes' => 'Regular maintenance completed',
                'created_at' => Carbon::now()->subDays(30),
            ],
            [
                'vehicle_id' => 2,
                'user_id' => 2,
                'service_type' => 'Full',
                'driver_name' => 'Peter Ochieng',
                'driver_phone' => '0734567890',
                'driver_email' => null,
                'current_mileage' => 78000,
                'status' => 'Completed',
                'service_bay_number' => 2,
                'service_notes' => 'Full service with brake pad replacement',
                'created_at' => Carbon::now()->subDays(15),
            ],
            [
                'vehicle_id' => 3,
                'user_id' => 3,
                'service_type' => 'Regular',
                'driver_name' => 'Mary Wanjiku',
                'driver_phone' => '0723456789',
                'driver_email' => 'mary.wanjiku@email.com',
                'current_mileage' => 32000,
                'status' => 'In Progress',
                'service_bay_number' => 1,
                'service_notes' => 'Oil change in progress',
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'vehicle_id' => 4,
                'user_id' => 2,
                'service_type' => 'Full',
                'driver_name' => 'Grace Achieng',
                'driver_phone' => '0745678901',
                'driver_email' => null,
                'current_mileage' => 56000,
                'status' => 'Open',
                'service_bay_number' => 3,
                'service_notes' => 'Customer reported engine noise',
                'created_at' => Carbon::now()->subDay(),
            ],
            [
                'vehicle_id' => 5,
                'user_id' => 3,
                'service_type' => 'Regular',
                'driver_name' => 'James Mwangi',
                'driver_phone' => '0756789012',
                'driver_email' => 'james.mwangi@email.com',
                'current_mileage' => 92000,
                'status' => 'Closed',
                'service_bay_number' => 2,
                'service_notes' => 'Routine checkup',
                'created_at' => Carbon::now()->subDays(45),
            ],
            [
                'vehicle_id' => 6,
                'user_id' => 2,
                'service_type' => 'Regular',
                'driver_name' => 'Peter Ochieng',
                'driver_phone' => '0734567890',
                'driver_email' => null,
                'current_mileage' => 41000,
                'status' => 'Completed',
                'service_bay_number' => 1,
                'service_notes' => 'Tire rotation and balancing',
                'created_at' => Carbon::now()->subDays(7),
            ],
            [
                'vehicle_id' => 7,
                'user_id' => 3,
                'service_type' => 'Full',
                'driver_name' => 'Grace Achieng',
                'driver_phone' => '0745678901',
                'driver_email' => null,
                'current_mileage' => 125000,
                'status' => 'Closed',
                'service_bay_number' => 2,
                'service_notes' => 'Major service with timing belt replacement',
                'created_at' => Carbon::now()->subDays(60),
            ],
            [
                'vehicle_id' => 8,
                'user_id' => 2,
                'service_type' => 'Regular',
                'driver_name' => 'James Mwangi',
                'driver_phone' => '0756789012',
                'driver_email' => 'james.mwangi@email.com',
                'current_mileage' => 67000,
                'status' => 'Open',
                'service_bay_number' => 3,
                'service_notes' => 'Waiting for parts',
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'vehicle_id' => 9,
                'user_id' => 3,
                'service_type' => 'Regular',
                'driver_name' => 'Mary Wanjiku',
                'driver_phone' => '0723456789',
                'driver_email' => 'mary.wanjiku@email.com',
                'current_mileage' => 89000,
                'status' => 'In Progress',
                'service_bay_number' => 1,
                'service_notes' => 'Brake system overhaul',
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'vehicle_id' => 10,
                'user_id' => 2,
                'service_type' => 'Full',
                'driver_name' => 'John Kamau',
                'driver_phone' => '0712345678',
                'driver_email' => 'john.kamau@email.com',
                'current_mileage' => 156000,
                'status' => 'Closed',
                'service_bay_number' => 4,
                'service_notes' => 'Complete overhaul',
                'created_at' => Carbon::now()->subDays(90),
            ],
        ];

        foreach ($services as $serviceData) {
            $service = Service::create($serviceData);

            // Create checklist for each service
            $checklistData = [
                'change_oil_filter' => true,
                'check_fluids' => true,
                'check_tires' => true,
                'belts_hoses' => rand(0, 1),
                'lubricate_chassis' => true,
                'brakes_bearings' => rand(0, 1),
                'battery' => true,
                'exhaust' => rand(0, 1),
                'cooling_system' => true,
                'transmission_fluid' => rand(0, 1),
                'lights' => true,
                'wipers' => rand(0, 1),
                'washer_fluid' => true,
                'shock_absorbers' => rand(0, 1),
            ];

            if ($service->service_type === 'Full') {
                $checklistData['replace_plugs'] = rand(0, 1);
                $checklistData['change_air_filter'] = true;
                $checklistData['check_brake_fluid'] = true;
            }

            $service->checklist()->create($checklistData);

            // Add repairs for some services
            if (in_array($service->status, ['Completed', 'Closed', 'In Progress'])) {
                $service->repairs()->create([
                    'diagnosis' => 'General inspection and maintenance',
                    'repair_action' => 'Performed standard service procedures',
                    'labor_cost' => rand(1000, 5000),
                    'additional_notes' => 'Service completed satisfactorily',
                ]);
            }

            // Add parts for some services
            if (in_array($service->status, ['Completed', 'Closed', 'In Progress'])) {
                $parts = [
                    ['Engine Oil', rand(3, 5), 800],
                    ['Oil Filter', 1, 500],
                    ['Air Filter', 1, 1200],
                ];

                foreach ($parts as $part) {
                    $service->parts()->create([
                        'part_name' => $part[0],
                        'quantity' => $part[1],
                        'unit_price' => $part[2],
                        'total_price' => $part[1] * $part[2],
                    ]);
                }
            }

            // Update service total cost
            $service->updateTotalCost();

            // Add payments for closed/completed services
            if (in_array($service->status, ['Completed', 'Closed'])) {
                $paymentAmount = $service->total_cost;
                
                $service->payments()->create([
                    'user_id' => 2,
                    'payment_method' => rand(0, 1) ? 'Cash' : 'M-Pesa',
                    'amount' => $paymentAmount,
                    'mpesa_transaction_code' => rand(0, 1) ? 'QK7H8J9K1L' : null,
                    'status' => 'Paid',
                    'notes' => 'Full payment received',
                ]);

                $service->updateTotalPaid();
            }
        }
    }
}
