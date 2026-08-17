<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Bapak Bos', 
            'email' => 'manager@erp.test', 
            'password' => Hash::make('password'), 
            'role' => 'manager'
        ]);
        
        User::create([
            'name' => 'Admin Logistik', 
            'email' => 'logistik@erp.test', 
            'password' => Hash::make('password'), 
            'role' => 'staff_logistic'
        ]);
        
        User::create([
            'name' => 'Admin Keuangan', 
            'email' => 'finance@erp.test', 
            'password' => Hash::make('password'), 
            'role' => 'staff_finance'
        ]);
    }
}