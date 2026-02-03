@extends('layouts.app') <!-- Extend the main layout template -->

@section('title', 'Add New Joke') <!-- Set the page title -->

@section('content') <!-- Define the main content section -->
    <h1>Add New Joke</h1>
    <!-- Form submits to the store method via POST -->
    <form action="{{ route('jokes.store') }}" method="POST">
        @csrf <!-- CSRF protection token (required for security) -->
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <!-- Input field for joke title, required attribute for HTML5 validation -->
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            <!-- Display validation error if title field fails validation -->
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <!-- Textarea for joke content, required for validation -->
            <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
            <!-- Display validation error if content field fails validation -->
            @error('content')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <!-- Submit button to create the joke -->
        <button type="submit" class="btn btn-primary">Create Joke</button>
        <!-- Cancel link back to jokes list -->
        <a href="{{ route('jokes.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection <!-- End of content section -->
