@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">🗓️ Schedules</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Event</th>
        <th>Activity Name</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($schedules as $schedule)
        <tr>
          <td>{{ $schedule->id }}</td>
          <td>{{ $schedule->event->title ?? '—' }}</td>
          <td>{{ $schedule->activity_name }}</td>
          <td>{{ $schedule->start_time ?? 'Not set' }}</td>
          <td>{{ $schedule->end_time ?? 'Not set' }}</td>
          <td class="text-center text-nowrap">
            <div class="d-flex justify-content-center gap-1">
              <a href="{{ route('schedules.show', $schedule) }}" class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="View" aria-label="View">
                <i class="bi bi-eye"></i>
              </a>
              <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" title="Edit" aria-label="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">No schedules found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-3">
    {{ $schedules->links() }}
  </div>
</div>
@endsection
