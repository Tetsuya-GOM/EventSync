@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Admins</h1>

    <a href="{{ route('admins.create') }}" class="btn btn-primary mb-3">Add Admin</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($admins as $admin)
            <tr>
                <td>{{ $admin->id }}</td>
                <td>{{ $admin->name }}</td>
                <td>{{ $admin->email }}</td>
                <td>{{ optional($admin->created_at)->format('M d, Y') }}</td>
                <td class="text-nowrap">
                    <div class="d-flex gap-1">
                        <a href="{{ route('admins.show', $admin) }}" class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="View" aria-label="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admins.edit', $admin) }}" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admins.destroy', $admin) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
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
