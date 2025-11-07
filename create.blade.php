@extends('layouts.app')

@section('content')
    <h1>Create Trip</h1>
    <form action="{{ route('trips.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="destination" class="form-label">Destination</label>
            <input type="text" class="form-control" id="destination" name="destination" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description"></textarea>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end_date" name="end_date" required>
        </div>
        <div class="mb-3">
    <label for="participants" class="form-label">Participants</label>
   <input type="text" name="participants" class="form-control" placeholder="Enter participant names">

    <small class="form-text text-muted">Hold Ctrl (or Cmd) to select multiple participants.</small>
</div>

        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('trips.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection