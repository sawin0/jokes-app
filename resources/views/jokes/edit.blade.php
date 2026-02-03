@extends('layouts.app') <!-- Extend the main layout template -->

@section('title', 'Edit Joke') <!-- Set the page title -->

@section('content') <!-- Define the main content section -->
    <h1>Edit Joke</h1>
    <!-- Form submits to the update method with the joke ID -->
    <form action="{{ route('jokes.update', $joke->id) }}" method="POST">
        @csrf <!-- CSRF protection token -->
        @method('PUT') <!-- Spoof PUT method since HTML forms only support GET/POST -->
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <!-- Input pre-filled with existing title or old input if validation failed -->
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $joke->title) }}"
                required>
            <!-- Show validation error for title field -->
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <!-- Textarea pre-filled with existing content or old input -->
            <textarea class="form-control" id="content" name="content" rows="5"
                required>{{ old('content', $joke->content) }}</textarea>
            <!-- Show validation error for content field -->
            @error('content')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <!-- Submit button to update the joke -->
        <button type="submit" class="btn btn-primary">Update Joke</button>
        <!-- Cancel link back to joke details -->
        <a href="{{ route('jokes.show', $joke->id) }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection <!-- End of content section -->
