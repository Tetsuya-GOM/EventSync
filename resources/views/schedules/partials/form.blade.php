<div class="grid grid-cols-1 gap-4">
  <div>
    <label class="block text-sm font-medium">Event</label>
    <select name="event_id" class="w-full border rounded p-2">
      <option value="">-- Select Event --</option>
      @foreach($events ?? \App\Models\Event::all() as $event)
        <option value="{{ $event->id }}" @selected(old('event_id', $schedule->event_id ?? '') == $event->id)>
          {{ $event->title }}
        </option>
      @endforeach
    </select>
    @error('event_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Activity Name</label>
    <input type="text" name="activity_name" value="{{ old('activity_name', $schedule->activity_name ?? '') }}" class="w-full border rounded p-2">
    @error('activity_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Start Time</label>
    <input type="time" name="start_time" value="{{ old('start_time', $schedule->start_time ?? '') }}" class="w-full border rounded p-2">
    @error('start_time') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">End Time</label>
    <input type="time" name="end_time" value="{{ old('end_time', $schedule->end_time ?? '') }}" class="w-full border rounded p-2">
    @error('end_time') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
</div>
