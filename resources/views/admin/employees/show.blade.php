@extends('layouts.adminlte')

@section('title', 'Employee Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee Details</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-default btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Employee ID:</th>
                                <td>{{ $employee->employee_id }}</td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $employee->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $employee->user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $employee->user->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>{{ $employee->user->address ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Position:</th>
                                <td>{{ $employee->position->name }}</td>
                            </tr>
                            <tr>
                                <th>Department:</th>
                                <td>{{ $employee->department ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Hire Date:</th>
                                <td>{{ $employee->hire_date }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if($employee->status == 'active')
                                        <span class="badge badge-success">{{ ucfirst($employee->status) }}</span>
                                    @elseif($employee->status == 'inactive')
                                        <span class="badge badge-warning">{{ ucfirst($employee->status) }}</span>
                                    @else
                                        <span class="badge badge-danger">{{ ucfirst($employee->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Bank Account:</th>
                                <td>{{ $employee->bank_account ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection