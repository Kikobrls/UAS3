<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\Employee;

class PayrollController extends BaseController
{
    /**
     * Display a listing of payrolls for employees under this manager.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // For now, we'll show all payrolls (in a real app, this would be filtered by department/team)
        $payrolls = Payroll::with('employee.user', 'employee.position')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('manager.payrolls.index', compact('payrolls'));
    }

    /**
     * Display the specified payroll.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // For now, we'll show any payroll (in a real app, this would be filtered by department/team)
        $payroll = Payroll::with('employee.user', 'employee.position')->findOrFail($id);
        return view('manager.payrolls.show', compact('payroll'));
    }
}