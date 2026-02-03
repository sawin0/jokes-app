<?php

namespace App\Http\Controllers;

use App\Models\Joke; // Import the Joke model to interact with the database
use Illuminate\Http\Request;

/**
 * JokeController handles CRUD operations for jokes.
 * This controller manages listing, creating, showing, editing, updating, and deleting jokes.
 */
class JokeController extends Controller
{
    /**
     * Display a listing of all jokes.
     * Retrieves all jokes from the database and passes them to the index view.
     */
    public function index()
    {
        $jokes = Joke::all(); // Get all jokes from the database
        return view('jokes.index', compact('jokes')); // Return the index view with jokes data
    }

    /**
     * Show the form for creating a new joke.
     * Displays the create form view.
     */
    public function create()
    {
        return view('jokes.create'); // Return the create form view
    }

    /**
     * Store a newly created joke in storage.
     * Validates the input data, creates a new joke, and redirects with success message.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data to ensure required fields are present and valid
        $request->validate([
            'title' => 'required|string|max:255', // Title is required, must be string, max 255 characters
            'content' => 'required|string', // Content is required, must be string (allows any length)
        ]);

        // Create a new joke record in the database using only the validated fields
        Joke::create($request->only(['title', 'content']));

        // Redirect back to the jokes index page with a success message stored in session
        return redirect()->route('jokes.index')->with('success', 'Joke created successfully!');
    }

    /**
     * Display the specified joke.
     * Finds the joke by ID and passes it to the show view.
     */
    public function show(string $id)
    {
        $joke = Joke::findOrFail($id); // Find the joke by ID or throw 404 if not found
        return view('jokes.show', compact('joke')); // Return the show view with the joke data
    }

    /**
     * Show the form for editing the specified joke.
     * Finds the joke by ID and passes it to the edit view.
     */
    public function edit(string $id)
    {
        $joke = Joke::findOrFail($id); // Find the joke by ID or throw 404 if not found
        return view('jokes.edit', compact('joke')); // Return the edit form view with the joke data
    }

    /**
     * Update the specified joke in storage.
     * Validates the input data, updates the joke, and redirects with success message.
     */
    public function update(Request $request, string $id)
    {
        // Validate the incoming request data to ensure data integrity
        $request->validate([
            'title' => 'required|string|max:255', // Title is required, string, max 255 characters
            'content' => 'required|string', // Content is required, string (text)
        ]);

        // Find the joke by ID or throw a 404 error if not found
        $joke = Joke::findOrFail($id);

        // Update the joke with the new validated data
        $joke->update($request->only(['title', 'content']));

        // Redirect to the jokes index with a success message
        return redirect()->route('jokes.index')->with('success', 'Joke updated successfully!');
    }

    /**
     * Remove the specified joke from storage.
     * Deletes the joke and redirects with success message.
     */
    public function destroy(string $id)
    {
        // Find the joke by ID or throw a 404 error if not found
        $joke = Joke::findOrFail($id);

        // Permanently delete the joke from the database
        $joke->delete();

        // Redirect to the jokes index with a success message
        return redirect()->route('jokes.index')->with('success', 'Joke deleted successfully!');
    }
}
