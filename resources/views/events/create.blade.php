@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('events.partials.form', ['event' => new App\Models\Event])
        <button type="submit" class="btn btn-success mt-3">Save Event</button>
        <a href="{{ route('events.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
