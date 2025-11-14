@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Edit Event</h1>

    <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('events.partials.form', ['event' => $event])
        <button type="submit" class="btn btn-primary mt-3">Update Event</button>
        <a href="{{ route('events.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
