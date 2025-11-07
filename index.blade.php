
@extends('layouts.app')
@section('content')
    <h1>Trips</h1>
    <a href="{{ route('trips.create') }}" class="btn btn-primary mb-3">Add New Trip</a>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Destination</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trips as $trip)
                <tr>
                    <td>{{ $trip->title }}</td>
                    <td>{{ $trip->destination }}</td>
                    <td>{{ $trip->start_date }}</td>
                    <td>{{ $trip->end_date }}</td>
                    <td>
                        <a href="{{ route('trips.show', $trip) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('trips.edit', $trip) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('trips.destroy', $trip) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
@section('content')
<h1>All Trips</h1>

@if($trips && $trips->count() > 0)
    <ul>
        @foreach($trips as $trip)
            <li>{{ $trip->title }} - {{ $trip->destination }}</li>
        @endforeach
    </ul>
@else
    <p>No trips found.</p>
@endif
@endsection
