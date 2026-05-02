<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@payroll.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Finance Manager',
            'email'    => 'finance@payroll.com',
            'password' => Hash::make('password'),
            'role'     => 'finance',
        ]);

        $empUser = User::create([
            'name'     => 'John Doe',
            'email'    => 'john@payroll.com',
            'password' => Hash::make('password'),
            'role'     => 'employee',
        ]);

        Employee::create([
            'user_id'              => $empUser->id,
            'employee_id'          => 'EMP-ENG-0001',
            'name'                 => 'John Doe',
            'email'                => 'john@payroll.com',
            'phone'                => '+237670000001',
            'department'           => 'Engineering',
            'position'             => 'Software Developer',
            'base_salary'          => 350000,
            'housing_allowance'    => 50000,
            'transport_allowance'  => 20000,
            'tax_rate'             => 15,
            'pension_rate'         => 5,
            'mobile_money_number'  => '+237670000001',
            'payment_method'       => 'mobile_money',
        ]);
    }
}