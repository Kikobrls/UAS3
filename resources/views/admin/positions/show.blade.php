@extends('layouts.adminlte')

@section('title', 'Position Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Position Details</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.positions.index') }}" class="btn btn-default btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <a href="{{ route('admin.positions.edit', $position) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-borderless">
                            <tr>
                                <th>Position Name:</th>
                                <td>{{ $position->name }}</td>
                            </tr>
                            <tr>
                                <th>Base Salary:</th>
                                <td>Rp {{ number_format($position->base_salary, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Description:</th>
                                <td>{{ $position->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Created At:</th>
                                <td>{{ $position->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At:</th>
                                <td>{{ $position->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection