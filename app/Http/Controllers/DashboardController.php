<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    // API endpoint for FullCalendar
    public function events()
    {
        $events = Event::select('id', 'title', 'date', 'time', 'status', 'venue')->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title . ' (' . ucfirst($event->status) . ')',
                    'start' => $event->date . 'T' . ($event->time ?? '00:00'),
                    'color' => $event->status === 'cancelled' ? '#dc3545' : ($event->status === 'completed' ? '#198754' : '#0d6efd'),
                    'extendedProps' => [
                        'venue' => $event->venue,
                        'status' => ucfirst($event->status)
                    ]
                ];
            });

        return response()->json($events);
    }
}
