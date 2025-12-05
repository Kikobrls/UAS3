@extends('layouts.adminlte')

@section('title', 'Employees')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Employee List</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Employee
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee ID</th>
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
                                <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" 
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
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