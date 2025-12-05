<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Payroll;
use App\Models\Employee;

class PayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();
        
        foreach ($employees as $employee) {
            // Create sample payrolls for the last 3 months
            for ($i = 0; $i < 3; $i++) {
                $monthYear = date('Y-m', strtotime("-$i months"));
                
                // Check if payroll already exists
                $existingPayroll = Payroll::where('employee_id', $employee->id)
                    ->where('month_year', $monthYear)
                    ->first();
                
                if (!$existingPayroll) {
                    // Calculate random variations for allowances, deductions, etc.
                    $allowances = rand(0, 500000);
                    $deductions = rand(0, 200000);
                    $overtimePay = rand(0, 300000);
                    $bonus = rand(0, 1000000);
                    $taxDeduction = rand(50000, 150000);
                    
                    // Calculate total pay
                    $totalPay = $employee->position->base_salary + $allowances + $overtimePay + $bonus - $deductions - $taxDeduction;
                    
                    Payroll::create([
                        'employee_id' => $employee->id,
                        'base_salary' => $employee->position->base_salary,
                        'allowances' => $allowances,
                        'deductions' => $deductions,
                        'overtime_pay' => $overtimePay,
                        'bonus' => $bonus,
                        'tax_deduction' => $taxDeduction,
                        'total_pay' => $totalPay,
                        'month_year' => $monthYear,
                        'status' => ['pending', 'approved', 'paid'][array_rand(['pending', 'approved', 'paid'])],
                        'notes' => $i == 0 ? 'Latest payroll' : '',
                    ]);
                }
            }
        }
    }
}