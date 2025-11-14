<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index()
    {
        $events = Event::with(['category', 'department'])->latest()->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $categories = Category::all();
        $departments = Department::all();
        return view('events.create', compact('categories', 'departments'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'time' => 'nullable',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:upcoming,completed,cancelled',
            'expected_participants' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $validated['created_by'] = auth()->id() ?? 1; // fallback if no auth yet

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $event->load(['category', 'department', 'schedules', 'reports']);
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $categories = Category::all();
        $departments = Department::all();
        return view('events.edit', compact('event', 'categories', 'departments'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'time' => 'nullable',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:upcoming,completed,cancelled',
            'expected_participants' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    /**
     * Cancel the specified event (mark as cancelled).
     */
    public function cancel(Request $request, Event $event)
    {
        // Do not allow cancelling completed events
        if ($event->status === 'completed') {
            return redirect()
                ->route('events.show', $event)
                ->with('error', 'Completed events cannot be cancelled.');
        }

        if ($event->status !== 'cancelled') {
            $event->update(['status' => 'cancelled']);
        }

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event has been cancelled.');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}
