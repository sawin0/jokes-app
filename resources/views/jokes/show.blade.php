@extends('layouts.app') <!-- Extend the main layout template -->

@section('title', 'View Joke') <!-- Set the page title -->

@section('content') <!-- Define the main content section -->
    <!-- Display the joke's title as the main heading -->
    <h1>{{ $joke->title }}</h1>
    <!-- Display the full joke content -->
    <p>{{ $joke->content }}</p>

    <!-- Action buttons for the joke -->
    <a href="{{ route('jokes.edit', $joke->id) }}" class="btn btn-warning">Edit</a> <!-- Link to edit this joke -->

    <!-- Delete form with JavaScript confirmation dialog -->
    <form action="{{ route('jokes.destroy', $joke->id) }}" method="POST" class="d-inline"
        onsubmit="return confirm('Are you sure you want to delete this joke?')">
        @csrf <!-- CSRF protection token -->
        @method('DELETE') <!-- Spoof DELETE method -->
        <button type="submit" class="btn btn-danger">Delete</button> <!-- Delete button -->
    </form>

    <!-- Link back to the jokes list -->
    <a href="{{ route('jokes.index') }}" class="btn btn-secondary">Back to All Jokes</a>
@endsection <!-- End of content section -->
