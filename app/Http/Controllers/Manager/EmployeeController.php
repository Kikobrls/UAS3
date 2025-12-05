<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Position;

class EmployeeController extends BaseController
{
    /**
     * Display a listing of employees under the manager's supervision.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // For now, we'll show all employees
        // In a real application, this would be filtered by department/manager
        $employees = Employee::with('user', 'position')->paginate(10);
        
        return view('manager.employees.index', compact('employees'));
    }

    /**
     * Display the specified employee.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $employee = Employee::with('user', 'position')->findOrFail($id);
        
        return view('manager.employees.show', compact('employee'));
    }
}