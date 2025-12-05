@extends('layouts.adminlte')

@section('title', 'Manage Employees')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee List</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Hire Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->employee_id }}</td>
                            <td>{{ $employee->user->name }}</td>
                            <td>{{ $employee->position->name }}</td>
                            <td>{{ $employee->hire_date }}</td>
                            <td>
                                @if($employee->status == 'active')
                                    <span class="badge badge-success">{{ ucfirst($employee->status) }}</span>
                                @elseif($employee->status == 'inactive')
                                    <span class="badge badge-warning">{{ ucfirst($employee->status) }}</span>
                                @else
                                    <span class="badge badge-danger">{{ ucfirst($employee->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('manager.employees.show', $employee) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No employees found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $employees->links() }}
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>
@endsection