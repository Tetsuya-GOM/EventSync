@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">{{ $event->title }}</h1>

    <div class="row mb-4">
        <div class="col-md-6">
            <ul class="list-group">
                <li class="list-group-item"><strong>Description:</strong> {{ $event->description ?? 'N/A' }}</li>
                <li class="list-group-item"><strong>Date:</strong> {{ $event->date ?? 'N/A' }}</li>
                <li class="list-group-item"><strong>Time:</strong> {{ $event->time ?? 'N/A' }}</li>
                <li class="list-group-item"><strong>Venue:</strong> {{ $event->venue ?? 'N/A' }}</li>
            </ul>
        </div>
        <div class="col-md-6">
            <ul class="list-group">
                <li class="list-group-item"><strong>Status:</strong> {{ ucfirst($event->status) }}</li>
                <li class="list-group-item"><strong>Expected Participants:</strong> {{ $event->expected_participants ?? 'N/A' }}</li>
                <li class="list-group-item"><strong>Category:</strong> {{ $event->category->name ?? 'N/A' }}</li>
                <li class="list-group-item"><strong>Department:</strong> {{ $event->department->name ?? 'N/A' }}</li>
            </ul>
        </div>
    </div>

    {{-- Optional: Related Schedules --}}
    @if($event->schedules->count() > 0)
        <div class="mb-4">
            <h4>📅 Schedules</h4>
            <ul class="list-group">
                @foreach($event->schedules as $schedule)
                    <li class="list-group-item">
                        {{ $schedule->title ?? 'No Title' }} - {{ $schedule->date ?? 'No Date' }} {{ $schedule->time ?? '' }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Optional: Event Reports --}}
    @if($event->reports->count() > 0)
        <div class="mb-4">
            <h4>📝 Reports</h4>
            <ul class="list-group">
                @foreach($event->reports as $report)
                    <li class="list-group-item">
                        {{ $report->title ?? 'No Title' }} - {{ $report->created_at->format('Y-m-d') }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex gap-2">
        <a href="{{ route('events.index') }}" class="btn btn-secondary">Back to Events</a>
        <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">Edit Event</a>
        @if($event->status !== 'completed')
            <form action="{{ route('events.cancel', $event) }}" method="POST" onsubmit="return confirm('Mark this event as cancelled?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-warning">Cancel</button>
            </form>
        @endif
    </div>
</div>
@endsection
