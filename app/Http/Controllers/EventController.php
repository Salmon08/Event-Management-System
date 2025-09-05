<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
{
    $events = Event::select('id', 'name', 'venue', 'start_date', 'end_date', 'capacity')->get();
    $user = Auth::user();
    return Inertia::render('Events/Index', [
        'events' => $events,
        'auth' => [
            'user' => $user,
            'roles' => $user ? $user->getRoleNames() : [],
        ],
    ]);
}

    public function create()
    {
        return Inertia::render('Events/EventForm');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'capacity' => 'required|integer|min:1',
        ]);

        $data['created_by'] = auth()->id();

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');

    }

    public function edit($id)
{
    $event = Event::findOrFail($id);
    return Inertia::render('Events/EventForm', [
        'form' => $event,
        'isEdit' => true,
    ]);
}

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'venue' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'capacity' => 'required|integer|min:1',
        ]);

        $event = Event::findOrFail($id);
        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
       return response()->json(['message' => 'Event deleted']);
    }

    public function myEvents()
    {
        $events = auth()->user()->events()->latest()->get();

        return Inertia::render('MyEvents', [
            'events' => $events
        ]);
    }

    public function browse(Request $request)
    {
        $query = Event::query();

        // Search by event name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by start date range
        if ($request->filled('start_from')) {
            $query->whereDate('start_date', '>=', $request->start_from);
        }

        if ($request->filled('start_to')) {
            $query->whereDate('start_date', '<=', $request->start_to);
        }

        $events = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('BrowseEvents', [
            'events' => $events,
            'filters' => $request->only(['search', 'start_from', 'start_to']),
        ]);
    }
}
