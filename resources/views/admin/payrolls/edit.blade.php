@extends('layouts.adminlte')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Payroll</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.payrolls.index') }}">Payrolls</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Payroll #{{ $payroll->id }}</h3>
    </div>
    
    <form action="{{ route('admin.payrolls.update', $payroll->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="form-group">
                <label for="employee_id">Employee *</label>
                <select name="employee_id" id="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" 
                                data-base-salary="{{ $employee->position->base_salary }}"
                                {{ $employee->id == $payroll->employee_id ? 'selected' : '' }}>
                            {{ $employee->user->name }} - {{ $employee->position->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label for="month_year">Month/Year *</label>
                <input type="month" name="month_year" id="month_year" class="form-control" 
                       value="{{ $payroll->month_year }}" required>
            </div>
            
            <div class="form-group">
                <label for="base_salary">Base Salary</label>
                <input type="text" id="base_salary" class="form-control" readonly 
                       value="{{ $payroll->formatted_base_salary }}">
            </div>
            
            <div class="form-group">
                <label for="allowances">Allowances</label>
                <input type="number" step="0.01" name="allowances" id="allowances" class="form-control" 
                       value="{{ $payroll->allowances }}">
            </div>
            
            <div class="form-group">
                <label for="deductions">Deductions</label>
                <input type="number" step="0.01" name="deductions" id="deductions" class="form-control" 
                       value="{{ $payroll->deductions }}">
            </div>
            
            <div class="form-group">
                <label for="overtime_pay">Overtime Pay</label>
                <input type="number" step="0.01" name="overtime_pay" id="overtime_pay" class="form-control" 
                       value="{{ $payroll->overtime_pay }}">
            </div>
            
            <div class="form-group">
                <label for="bonus">Bonus</label>
                <input type="number" step="0.01" name="bonus" id="bonus" class="form-control" 
                       value="{{ $payroll->bonus }}">
            </div>
            
            <div class="form-group">
                <label for="tax_deduction">Tax Deduction</label>
                <input type="number" step="0.01" name="tax_deduction" id="tax_deduction" class="form-control" 
                       value="{{ $payroll->tax_deduction }}">
            </div>
            
            <div class="form-group">
                <label for="total_pay">Total Pay</label>
                <input type="text" id="total_pay" class="form-control" readonly 
                       value="{{ $payroll->formatted_total_pay }}">
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="pending" {{ $payroll->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $payroll->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="paid" {{ $payroll->status == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" class="form-control">{{ $payroll->notes }}</textarea>
            </div>
        </div>
        
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update Payroll</button>
            <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    const baseSalaryInput = document.getElementById('base_salary');
    const allowancesInput = document.getElementById('allowances');
    const deductionsInput = document.getElementById('deductions');
    const overtimePayInput = document.getElementById('overtime_pay');
    const bonusInput = document.getElementById('bonus');
    const taxDeductionInput = document.getElementById('tax_deduction');
    const totalPayInput = document.getElementById('total_pay');
    
    function calculateTotalPay() {
        const baseSalary = parseFloat(employeeSelect.options[employeeSelect.selectedIndex].dataset.baseSalary) || 0;
        const allowances = parseFloat(allowancesInput.value) || 0;
        const deductions = parseFloat(deductionsInput.value) || 0;
        const overtimePay = parseFloat(overtimePayInput.value) || 0;
        const bonus = parseFloat(bonusInput.value) || 0;
        const taxDeduction = parseFloat(taxDeductionInput.value) || 0;
        
        const totalPay = baseSalary + allowances + overtimePay + bonus - deductions - taxDeduction;
        
        baseSalaryInput.value = 'Rp ' + baseSalary.toLocaleString('id-ID');
        totalPayInput.value = 'Rp ' + totalPay.toLocaleString('id-ID');
    }
    
    employeeSelect.addEventListener('change', calculateTotalPay);
    allowancesInput.addEventListener('input', calculateTotalPay);
    deductionsInput.addEventListener('input', calculateTotalPay);
    overtimePayInput.addEventListener('input', calculateTotalPay);
    bonusInput.addEventListener('input', calculateTotalPay);
    taxDeductionInput.addEventListener('input', calculateTotalPay);
    
    // Initialize calculation
    calculateTotalPay();
});
</script>
@endsection