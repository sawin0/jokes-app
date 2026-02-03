<?php

use App\Http\Controllers\JokeController; // Import the JokeController for handling joke routes
use Illuminate\Support\Facades\Route;

// Default route - show jokes list instead of welcome page
// This makes the homepage display the jokes index
Route::get('/', [JokeController::class, 'index']);

// Resource routes for jokes CRUD operations
// This single line creates 7 routes automatically:
// GET /jokes (index) - list all jokes
// GET /jokes/create (create) - show create form
// POST /jokes (store) - save new joke
// GET /jokes/{id} (show) - view single joke
// GET /jokes/{id}/edit (edit) - show edit form
// PUT/PATCH /jokes/{id} (update) - update joke
// DELETE /jokes/{id} (destroy) - delete joke
Route::resource('jokes', JokeController::class);
