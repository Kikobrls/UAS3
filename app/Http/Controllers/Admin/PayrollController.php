<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Facades\DB;

class PayrollController extends BaseController
{
    /**
     * Display a listing of payrolls.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $payrolls = Payroll::with('employee.user', 'employee.position')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.payrolls.index', compact('payrolls'));
    }

    /**
     * Show the form for creating a new payroll.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::with('user', 'position')->get();
        return view('admin.payrolls.create', compact('employees'));
    }

    /**
     * Store a newly created payroll in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month_year' => 'required|string',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'tax_deduction' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check if payroll already exists for this employee and month
        $existingPayroll = Payroll::where('employee_id', $request->employee_id)
            ->where('month_year', $request->month_year)
            ->first();

        if ($existingPayroll) {
            return redirect()->back()->withErrors(['error' => 'Payroll for this employee and month already exists.']);
        }

        // Get employee with position
        $employee = Employee::with('position')->findOrFail($request->employee_id);
        
        // Calculate base salary from position
        $baseSalary = $employee->position->base_salary;
        
        // Calculate total pay
        $allowances = $request->allowances ?? 0;
        $deductions = $request->deductions ?? 0;
        $overtimePay = $request->overtime_pay ?? 0;
        $bonus = $request->bonus ?? 0;
        $taxDeduction = $request->tax_deduction ?? 0;
        
        $totalPay = $baseSalary + $allowances + $overtimePay + $bonus - $deductions - $taxDeduction;

        // Create payroll
        $payroll = Payroll::create([
            'employee_id' => $request->employee_id,
            'base_salary' => $baseSalary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'tax_deduction' => $taxDeduction,
            'total_pay' => $totalPay,
            'month_year' => $request->month_year,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll created successfully.');
    }

    /**
     * Display the specified payroll.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payroll = Payroll::with('employee.user', 'employee.position')->findOrFail($id);
        return view('admin.payrolls.show', compact('payroll'));
    }

    /**
     * Show the form for editing the specified payroll.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $payroll = Payroll::findOrFail($id);
        $employees = Employee::with('user', 'position')->get();
        
        return view('admin.payrolls.edit', compact('payroll', 'employees'));
    }

    /**
     * Update the specified payroll in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month_year' => 'required|string',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'tax_deduction' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,approved,paid',
            'notes' => 'nullable|string',
        ]);

        $payroll = Payroll::findOrFail($id);

        // Check if another payroll already exists for this employee and month
        $existingPayroll = Payroll::where('employee_id', $request->employee_id)
            ->where('month_year', $request->month_year)
            ->where('id', '!=', $id)
            ->first();

        if ($existingPayroll) {
            return redirect()->back()->withErrors(['error' => 'Payroll for this employee and month already exists.']);
        }

        // Get employee with position
        $employee = Employee::with('position')->findOrFail($request->employee_id);
        
        // Calculate base salary from position
        $baseSalary = $employee->position->base_salary;
        
        // Calculate total pay
        $allowances = $request->allowances ?? 0;
        $deductions = $request->deductions ?? 0;
        $overtimePay = $request->overtime_pay ?? 0;
        $bonus = $request->bonus ?? 0;
        $taxDeduction = $request->tax_deduction ?? 0;
        
        $totalPay = $baseSalary + $allowances + $overtimePay + $bonus - $deductions - $taxDeduction;

        // Update payroll
        $payroll->update([
            'employee_id' => $request->employee_id,
            'base_salary' => $baseSalary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'tax_deduction' => $taxDeduction,
            'total_pay' => $totalPay,
            'month_year' => $request->month_year,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll updated successfully.');
    }

    /**
     * Remove the specified payroll from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->delete();

        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll deleted successfully.');
    }

    /**
     * Approve the specified payroll.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function approve($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'approved']);

        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll approved successfully.');
    }

    /**
     * Mark the specified payroll as paid.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function pay($id)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update(['status' => 'paid']);

        return redirect()->route('admin.payrolls.index')->with('success', 'Payroll marked as paid successfully.');
    }

    /**
     * Show the form for generating payrolls.
     *
     * @return \Illuminate\Http\Response
     */
    public function showGenerateForm()
    {
        $employees = Employee::with('user', 'position')->get();
        $positions = Position::all();
        return view('admin.payrolls.generate', compact('employees', 'positions'));
    }

    /**
     * Generate payrolls for multiple employees.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function generate(Request $request)
    {
        $request->validate([
            'month_year' => 'required|string',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $generatedCount = 0;
        $monthYear = $request->month_year;

        foreach ($request->employee_ids as $employeeId) {
            // Check if payroll already exists for this employee and month
            $existingPayroll = Payroll::where('employee_id', $employeeId)
                ->where('month_year', $monthYear)
                ->first();

            if (!$existingPayroll) {
                // Get employee with position
                $employee = Employee::with('position')->findOrFail($employeeId);
                
                // Calculate base salary from position
                $baseSalary = $employee->position->base_salary;
                
                // Create payroll with default values
                Payroll::create([
                    'employee_id' => $employeeId,
                    'base_salary' => $baseSalary,
                    'allowances' => 0,
                    'deductions' => 0,
                    'overtime_pay' => 0,
                    'bonus' => 0,
                    'tax_deduction' => 0,
                    'total_pay' => $baseSalary,
                    'month_year' => $monthYear,
                    'status' => 'pending',
                ]);
                
                $generatedCount++;
            }
        }

        return redirect()->route('admin.payrolls.index')->with('success', "Generated payrolls for $generatedCount employees.");
    }
}