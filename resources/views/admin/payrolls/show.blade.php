@extends('layouts.adminlte')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Payroll Details</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.payrolls.index') }}">Payrolls</a></li>
                <li class="breadcrumb-item active">Details</li>
            </ol>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Payroll #{{ $payroll->id }} - {{ $payroll->month_name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">Back to List</a>
            <a href="{{ route('admin.payrolls.edit', $payroll->id) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th>Employee:</th>
                        <td>{{ $payroll->employee->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Position:</th>
                        <td>{{ $payroll->employee->position->name }}</td>
                    </tr>
                    <tr>
                        <th>Month/Year:</th>
                        <td>{{ $payroll->month_name }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($payroll->status == 'pending')
                                <span class="badge bg-warning">{{ ucfirst($payroll->status) }}</span>
                            @elseif($payroll->status == 'approved')
                                <span class="badge bg-info">{{ ucfirst($payroll->status) }}</span>
                            @elseif($payroll->status == 'paid')
                                <span class="badge bg-success">{{ ucfirst($payroll->status) }}</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th>Created At:</th>
                        <td>{{ $payroll->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At:</th>
                        <td>{{ $payroll->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                    @if($payroll->notes)
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $payroll->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Amount (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Base Salary</td>
                                <td class="text-right">{{ $payroll->formatted_base_salary }}</td>
                            </tr>
                            <tr>
                                <td>Allowances</td>
                                <td class="text-right">{{ $payroll->formatted_allowances }}</td>
                            </tr>
                            <tr>
                                <td>Overtime Pay</td>
                                <td class="text-right">{{ $payroll->formatted_overtime_pay }}</td>
                            </tr>
                            <tr>
                                <td>Bonus</td>
                                <td class="text-right">{{ $payroll->formatted_bonus }}</td>
                            </tr>
                            <tr>
                                <td>Deductions</td>
                                <td class="text-right text-danger">- {{ $payroll->formatted_deductions }}</td>
                            </tr>
                            <tr>
                                <td>Tax Deduction</td>
                                <td class="text-right text-danger">- {{ $payroll->formatted_tax_deduction }}</td>
                            </tr>
                            <tr class="table-active">
                                <th>Total Pay</th>
                                <th class="text-right">{{ $payroll->formatted_total_pay }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-footer">
        @if($payroll->status == 'pending')
            <a href="{{ route('admin.payrolls.approve', $payroll->id) }}" class="btn btn-success" 
               onclick="return confirm('Are you sure you want to approve this payroll?')">Approve</a>
        @elseif($payroll->status == 'approved')
            <a href="{{ route('admin.payrolls.pay', $payroll->id) }}" class="btn btn-success" 
               onclick="return confirm('Are you sure you want to mark this payroll as paid?')">Mark as Paid</a>
        @endif
        
        <form action="{{ route('admin.payrolls.destroy', $payroll->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" 
                    onclick="return confirm('Are you sure you want to delete this payroll?')">Delete</button>
        </form>
    </div>
</div>
@endsection