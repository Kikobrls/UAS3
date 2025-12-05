@extends('layouts.adminlte')

@section('content')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>My Payrolls</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Payrolls</li>
            </ol>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Payroll History</h3>
    </div>
    
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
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
                        <a href="{{ route('employee.payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No payrolls found.</td>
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