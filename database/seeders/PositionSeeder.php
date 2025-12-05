<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'name' => 'Administrator',
                'description' => 'System administrator with full access',
                'base_salary' => 15000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager',
                'description' => 'Department manager with managerial access',
                'base_salary' => 12000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HR Staff',
                'description' => 'Human resources staff',
                'base_salary' => 8000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Accountant',
                'description' => 'Finance and accounting staff',
                'base_salary' => 9000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Employee',
                'description' => 'Regular employee',
                'base_salary' => 7000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
