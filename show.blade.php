@extends('layouts.app')

@section('content')
    <h1>{{ $trip->title }}</h1>
    <p><strong>Destination:</strong> {{ $trip->destination }}</p>
    <p><strong>Description:</strong> {{ $trip->description }}</p>
    <p><strong>Start Date:</strong> {{ $trip->start_date }}</p>
    <p><strong>End Date:</strong> {{ $trip->end_date }}</p>
    <p><strong>Participants:</strong>
        @foreach($trip->users as $user)
            {{ $user->name }} ({{ $user->email }})
            @if(!$loop->last), @endif
        @endforeach
    </p>
    <a href="{{ route('trips.edit', $trip) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('trips.index') }}" class="btn btn-secondary">Back</a>
@endsection