@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">🎉 Events</h1>

    <a href="{{ route('events.create') }}" class="btn btn-primary mb-3">Add Event</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Status</th>
                <th>Category</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->title }}</td>
                <td>{{ $event->date }} {{ $event->time }}</td>
                <td>{{ $event->venue }}</td>
                <td>
                    <span class="badge
                        {{ $event->status == 'upcoming' ? 'bg-primary' : '' }}
                        {{ $event->status == 'completed' ? 'bg-success' : '' }}
                        {{ $event->status == 'cancelled' ? 'bg-danger' : '' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td>{{ $event->category->name ?? 'N/A' }}</td>
                <td>{{ $event->department->name ?? 'N/A' }}</td>
                <td class="text-nowrap">
                    <div class="d-flex gap-1">
                        <a href="{{ route('events.show', $event) }}" class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="View" aria-label="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="d-inline">
                            @csrf
                            @method('DELETE')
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

