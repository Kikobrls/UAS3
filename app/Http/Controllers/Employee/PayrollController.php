<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;

class PayrollController extends BaseController
{
    /**
     * Display a listing of payroll records for the authenticated employee.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get payroll records for the authenticated employee
        $employee = Auth::user()->employee;
        $payrolls = Payroll::where('employee_id', $employee->id)
            ->with('employee.user', 'employee.position')
            ->paginate(10);
        
        return view('employee.payrolls.index', compact('payrolls'));
    }

    /**
     * Display the specified payroll record.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Get payroll record for the authenticated employee
        $employee = Auth::user()->employee;
        $payroll = Payroll::where('employee_id', $employee->id)
            ->with('employee.user', 'employee.position')
            ->findOrFail($id);
        
        return view('employee.payrolls.show', compact('payroll'));
    }
}