@extends('layouts.adminlte')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Generate Payrolls</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.payrolls.index') }}">Payrolls</a></li>
                <li class="breadcrumb-item active">Generate</li>
            </ol>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Generate Payrolls</h3>
    </div>
    
    <form action="{{ route('admin.payrolls.generate') }}" method="POST">
        @csrf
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
                <label for="month_year">Month/Year *</label>
                <input type="month" name="month_year" id="month_year" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Select Employees *</label>
                <div class="form-check">
                    <input type="checkbox" id="select-all" class="form-check-input">
                    <label for="select-all" class="form-check-label">Select All</label>
                </div>
                <div class="mt-2">
                    @foreach($employees as $employee)
                        <div class="form-check">
                            <input type="checkbox" name="employee_ids[]" id="employee_{{ $employee->id }}" 
                                   value="{{ $employee->id }}" class="form-check-input employee-checkbox">
                            <label for="employee_{{ $employee->id }}" class="form-check-label">
                                {{ $employee->user->name }} - {{ $employee->position->name }} 
                                (Base Salary: Rp {{ number_format($employee->position->base_salary, 0, ',', '.') }})
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Generate Payrolls</button>
            <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const employeeCheckboxes = document.querySelectorAll('.employee-checkbox');
    
    selectAllCheckbox.addEventListener('change', function() {
        employeeCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });
    
    employeeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (!this.checked) {
                selectAllCheckbox.checked = false;
            } else {
                const allChecked = Array.from(employeeCheckboxes).every(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
            }
        });
    });
});
</script>
@endsection