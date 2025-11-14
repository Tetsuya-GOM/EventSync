@extends('layouts.app')

@section('content')
<div class="container">
  <h1 class="mb-4">Edit Schedule</h1>

  <form action="{{ route('schedules.update', $schedule) }}" method="POST" class="card card-body">
    @csrf
    @method('PUT')
    @include('schedules.partials.form')

    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-success">Update</button>
      <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
