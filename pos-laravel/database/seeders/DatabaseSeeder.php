<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'full_name' => 'Ana Santos',
            'email' => 'ana.santos@example.com',
            'phone' => '09171234567',
        ]);

        Customer::create([
            'full_name' => 'Richard Webber',
            'email' => 'richard.webber@example.com',
            'phone' => '09181234567',
        ]);

        Customer::create([
            'full_name' => 'Leonardo Dicaprio',
            'email' => 'leonardo.dicaprio@example.com',
            'phone' => '09191234567',
        ]);

        Customer::create([
            'full_name' => 'Emily Blunt',
            'email' => 'emily.blunt@example.com',
            'phone' => '09201234567',
        ]);

        Customer::create([
            'full_name' => 'Anne Hathaway',
            'email' => 'anne.hathaway@example.com',
            'phone' => '09211234567',
        ]);

        User::create([
            'username' => 'admin',
            'full_name' => 'Admin User',
        ]);

        User::create([
            'username' => 'cashier1',
            'full_name' => 'Cashier One',
        ]);

        User::create([
            'username' => 'cashier2',
            'full_name' => 'Cashier Two',
        ]);

        User::create([
            'username' => 'manager',
            'full_name' => 'Manager User',
        ]);

        User::create([
            'username' => 'staff',
            'full_name' => 'Staff User',
        ]);
    }
}