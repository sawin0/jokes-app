@extends('layouts.app') <!-- Extend the main layout -->

@section('title', 'All Jokes') <!-- Set page title -->

@section('content')
    <h1>All Jokes</h1>
    <a href="{{ route('jokes.create') }}" class="btn btn-primary mb-3">Add New Joke</a> <!-- Link to create new joke -->

    @if($jokes->count() > 0) <!-- Check if there are jokes to display -->
        <div class="row">
            @foreach($jokes as $joke) <!-- Loop through each joke -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $joke->title }}</h5> <!-- Display joke title -->
                            <p class="card-text">{{ Str::limit($joke->content, 100) }}</p> <!-- Display truncated content -->
                            <a href="{{ route('jokes.show', $joke->id) }}" class="btn btn-info">View</a>
                            <!-- Link to view full joke -->
                            <a href="{{ route('jokes.edit', $joke->id) }}" class="btn btn-warning">Edit</a>
                            <!-- Link to edit joke -->
                            <form action="{{ route('jokes.destroy', $joke->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this joke?')">
                                <!-- Delete form with confirmation -->
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No jokes found. <a href="{{ route('jokes.create') }}">Create one now!</a></p> <!-- Message if no jokes -->
    @endif
@endsection
