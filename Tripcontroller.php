<?php
namespace App\Http\Controllers;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class TripController extends Controller
{public function index()
    {
        // Show only trips the authenticated user is part of
        $trips = trips::all();

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        $users = User::all(); // For participant selection
        return view('trips.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'participants' => 'array', // Array of user IDs
            'participants.*' => 'exists:users,id',
        ]);

        
        $trip = Trip::create($request->only(['title', 'destination', 'description', 'start_date', 'end_date']));

// Attach current user + selected participants
$participants = $request->participants ?? [];
$participants[] = $request->user()->id;

$trip->users()->attach($participants);

    }

    public function show(Trip $trip)
    {
        $this->authorize('view', $trip); // Ensure user is a participant
        return view('trips.show', compact('trip'));
    }

    public function edit(Trip $trip)
    {
        $this->authorize('update', $trip); // Ensure user is a participant
        $users = User::all();
        return view('trips.edit', compact('trip', 'users'));
    }

    public function update(Request $request, Trip $trip)
    {
        $this->authorize('update', $trip);
        $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'participants' => 'array',
            'participants.*' => 'exists:users,id',
        ]);

        $trip->update($request->only(['title', 'destination', 'description', 'start_date', 'end_date']));
        $trip->users()->sync($request->participants ?? []); // Sync participants (removes old, adds new)

        return redirect()->route('trips.index')->with('success', 'Trip updated successfully!');
    }

    public function destroy(Trip $trip)
    {
        $this->authorize('delete', $trip);
        $trip->delete();
        return redirect()->route('trips.index')->with('success', 'Trip deleted successfully!');
    }
}