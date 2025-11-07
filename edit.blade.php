@extends('layouts.app')

@section('content')
    <h1>Edit Trip</h1>
    <form action="{{ route('trips.update', $trip) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $trip->title }}" required>
        </div>
        <div class="mb-3">
            <label for="destination" class="form-label">Destination</label>
            <input type="text" class="form-control" id="destination" name="destination" value="{{ $trip->destination }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description">{{ $trip->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $trip->start_date }}" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $trip->end_date }}" required>
        </div>
        <div class="mb-3">
            <label for="participants" class="form-label">Participants</label>
            <select multiple class="form-control" id="participants" name="participants[]">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $trip->users->contains($user->id) ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
            <small class="form-text text-muted">Hold Ctrl (or Cmd) to select multiple.</small>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('trips.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection