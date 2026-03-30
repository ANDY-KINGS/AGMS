<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'full_name' => 'John Kamau',
                'phone' => '0712345678',
                'email' => 'john.kamau@email.com',
                'address' => '123 Kimathi Street, Nairobi',
                'national_id' => '12345678',
            ],
            [
                'full_name' => 'Mary Wanjiku',
                'phone' => '0723456789',
                'email' => 'mary.wanjiku@email.com',
                'address' => '456 Moi Avenue, Nairobi',
                'national_id' => '23456789',
            ],
            [
                'full_name' => 'Peter Ochieng',
                'phone' => '0734567890',
                'email' => 'peter.ochieng@email.com',
                'address' => '789 Kenyatta Avenue, Nairobi',
                'national_id' => '34567890',
            ],
            [
                'full_name' => 'Grace Achieng',
                'phone' => '0745678901',
                'email' => 'grace.achieng@email.com',
                'address' => '321 Uhuru Highway, Nairobi',
                'national_id' => '45678901',
            ],
            [
                'full_name' => 'James Mwangi',
                'phone' => '0756789012',
                'email' => 'james.mwangi@email.com',
                'address' => '654 Haile Selassie Avenue, Nairobi',
                'national_id' => '56789012',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
