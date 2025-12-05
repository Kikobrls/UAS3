@extends('layouts.adminlte')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Payroll Management</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Payrolls</li>
            </ol>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Payroll List</h3>
        <div class="card-tools">
            <a href="{{ route('admin.payrolls.create') }}" class="btn btn-primary">Create New Payroll</a>
        </div>
    </div>
    
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Position</th>
                    <th>Month/Year</th>
                    <th>Base Salary</th>
                    <th>Total Pay</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $payroll)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payroll->employee->user->name }}</td>
                    <td>{{ $payroll->employee->position->name }}</td>
                    <td>{{ $payroll->month_name }}</td>
                    <td>{{ $payroll->formatted_base_salary }}</td>
                    <td>{{ $payroll->formatted_total_pay }}</td>
                    <td>
                        @if($payroll->status == 'pending')
                            <span class="badge bg-warning">{{ ucfirst($payroll->status) }}</span>
                        @elseif($payroll->status == 'approved')
                            <span class="badge bg-info">{{ ucfirst($payroll->status) }}</span>
                        @elseif($payroll->status == 'paid')
                            <span class="badge bg-success">{{ ucfirst($payroll->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('admin.payrolls.edit', $payroll->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        
                        @if($payroll->status == 'pending')
                            <a href="{{ route('admin.payrolls.approve', $payroll->id) }}" class="btn btn-success btn-sm" 
                               onclick="return confirm('Are you sure you want to approve this payroll?')">Approve</a>
                        @elseif($payroll->status == 'approved')
                            <a href="{{ route('admin.payrolls.pay', $payroll->id) }}" class="btn btn-success btn-sm" 
                               onclick="return confirm('Are you sure you want to mark this payroll as paid?')">Pay</a>
                        @endif
                        
                        <form action="{{ route('admin.payrolls.destroy', $payroll->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to delete this payroll?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No payrolls found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer clearfix">
        {{ $payrolls->links() }}
    </div>
</div>
@endsection