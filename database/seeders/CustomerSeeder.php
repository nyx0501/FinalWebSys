<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['full_name' => 'Maria Santos', 'email' => 'maria.santos@gmail.com', 'phone' => '0917-123-4567'],
            ['full_name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz@gmail.com', 'phone' => '0918-234-5678'],
            ['full_name' => 'Ana Reyes', 'email' => 'ana.reyes@gmail.com', 'phone' => '0919-345-6789'],
            ['full_name' => 'Carlos Garcia', 'email' => 'carlos.garcia@gmail.com', 'phone' => '0920-456-7890'],
            ['full_name' => 'Liza Mendoza', 'email' => 'liza.mendoza@gmail.com', 'phone' => '0921-567-8901'],
            ['full_name' => 'Paolo Villanueva', 'email' => 'paolo.villanueva@gmail.com', 'phone' => '0922-678-9012'],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(['email' => $customer['email']], $customer);
        }
    }
}