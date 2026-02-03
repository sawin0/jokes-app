<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Joke Model
 *
 * This model represents a joke in the application.
 * It handles the data for jokes including title and content.
 * Laravel automatically determines the table name as 'jokes' (plural of model name).
 */
class Joke extends Model
{
    // Define the fields that can be mass-assigned
    protected $fillable = [
        'title', // The title of the joke
        'content', // The content/body of the joke
    ];
}
