@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">🏢 Departments</h1>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">Add Department</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Head</th>
                <th>Contact Info</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($departments as $department)
            <tr>
                <td>{{ $department->id }}</td>
                <td>{{ $department->name }}</td>
                <td>{{ $department->head_name ?? 'N/A' }}</td>
                <td>{{ $department->contact_info ?? 'N/A' }}</td>
                <td>{{ optional($department->created_at)->format('M d, Y') }}</td>
                <td class="text-nowrap">
                    <div class="d-flex gap-1">
                        <a href="{{ route('departments.show', $department) }}" class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="View" aria-label="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
