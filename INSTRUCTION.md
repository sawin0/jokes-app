# Laravel CRUD Jokes App – Complete Guide

This guide helps you build a complete CRUD (Create, Read, Update, Delete) application for managing jokes using Laravel. It's designed for beginners with detailed steps and quick reference sections.

---

## Prerequisites

- **PHP ≥ 8.1** → Check with `php --version`
- **Composer** → Check with `composer --version`
- Basic terminal/command line knowledge

**Why these?** PHP runs Laravel, Composer manages project dependencies.

---

## 1. Create Your Laravel Project

### Step-by-Step:

1. Open your terminal/command prompt
2. Run: `composer create-project laravel/laravel jokes-app --prefer-dist`
3. Wait for installation (may take a few minutes)
4. Navigate to project: `cd jokes-app`
5. Copy environment file: `cp .env.example .env`
6. Generate app key: `php artisan key:generate`

### What This Does:

- Downloads Laravel and all required libraries
- Creates project folder with proper structure
- Sets up configuration files

### Database Setup (SQLite):

Edit `.env` file and change:

```
DB_CONNECTION=sqlite
```

Then create database file:

```bash
touch database/database.sqlite
```

**Why SQLite?** Simple setup - no separate database server needed!

---

## 2. Create Database Table (Migration)

### Step-by-Step:

1. Run: `php artisan make:migration create_jokes_table`
2. Open the created file in `database/migrations/`
3. Add fields to the `up()` method:

```php
public function up(): void
{
    Schema::create('jokes', function (Blueprint $table) {
        $table->id(); // Auto-incrementing ID
        $table->string('title'); // Joke title (required)
        $table->text('content'); // Joke content (required)
        $table->timestamps(); // Created/updated timestamps
    });
}
```

4. Run: `php artisan migrate`

### What This Does:

- Creates `jokes` table in database
- Defines columns: id, title, content, timestamps
- Tracks database changes (version control for DB)

---

## 3. Create Model

### Step-by-Step:

1. Run: `php artisan make:model Joke`
2. Open `app/Models/Joke.php`
3. Add fillable fields:

```php
class Joke extends Model
{
    protected $fillable = [
        'title',   // Allow title to be set
        'content'  // Allow content to be set
    ];
}
```

### What This Does:

- Represents jokes table in code
- Protects against mass-assignment security issues

---

## 4. Create Controller

### Step-by-Step:

1. Run: `php artisan make:controller JokeController --resource`
2. Open `app/Http/Controllers/JokeController.php`
3. Implement each method:

```php
<?php
namespace App\Http\Controllers;
use App\Models\Joke;
use Illuminate\Http\Request;

class JokeController extends Controller
{
    public function index() {
        $jokes = Joke::all();
        return view('jokes.index', compact('jokes'));
    }

    public function create() {
        return view('jokes.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);
        Joke::create($request->only(['title', 'content']));
        return redirect()->route('jokes.index')->with('success', 'Joke added!');
    }

    public function show($id) {
        $joke = Joke::findOrFail($id);
        return view('jokes.show', compact('joke'));
    }

    public function edit($id) {
        $joke = Joke::findOrFail($id);
        return view('jokes.edit', compact('joke'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);
        $joke = Joke::findOrFail($id);
        $joke->update($request->only(['title', 'content']));
        return redirect()->route('jokes.index')->with('success', 'Joke updated!');
    }

    public function destroy($id) {
        $joke = Joke::findOrFail($id);
        $joke->delete();
        return redirect()->route('jokes.index')->with('success', 'Joke deleted!');
    }
}
```

### What This Does:

- Handles all CRUD operations
- Validates input data
- Shows appropriate views
- Redirects with success messages

---

## 5. Set Up Routes

### Step-by-Step:

1. Open `routes/web.php`
2. Add:

```php
use App\Http\Controllers\JokeController;

Route::get('/', [JokeController::class, 'index']);  // Show jokes on homepage
Route::resource('jokes', JokeController::class);   // All CRUD routes
```

### What This Does:

- Connects URLs to controller methods
- `Route::resource` creates 7 routes automatically
- Root URL (`/`) shows jokes list

---

## 6. Create Views (User Interface)

### Layout (Base Template)

Create `resources/views/layouts/app.blade.php`:

```html
<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title', 'Jokes App')</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
            rel="stylesheet"
        />
    </head>
    <body>
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="/">Jokes App</a>
                <a class="btn btn-primary" href="{{ route('jokes.create') }}"
                    >Add Joke</a
                >
            </div>
        </nav>

        <div class="container mt-4">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </div>
            @endif @yield('content')
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
```

### Individual Pages

**List All Jokes** - `resources/views/jokes/index.blade.php`:

```html
@extends('layouts.app') @section('content')
<h1>All Jokes</h1>
@if($jokes->count() > 0)
<div class="row">
    @foreach($jokes as $joke)
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5>{{ $joke->title }}</h5>
                <p>{{ Str::limit($joke->content, 100) }}</p>
                <a
                    href="{{ route('jokes.show', $joke->id) }}"
                    class="btn btn-info"
                    >View</a
                >
                <a
                    href="{{ route('jokes.edit', $joke->id) }}"
                    class="btn btn-warning"
                    >Edit</a
                >
                <form
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Delete this joke?')"
                >
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<p>No jokes yet! <a href="{{ route('jokes.create') }}">Add one</a></p>
@endif @endsection
```

**Add New Joke** - `resources/views/jokes/create.blade.php`:

```html
@extends('layouts.app') @section('content')
<h1>Add New Joke</h1>
<form method="POST">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input
            type="text"
            name="title"
            class="form-control"
            value="{{ old('title') }}"
            required
        />
        @error('title')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5" required>
{{ old('content') }}</textarea
        >
        @error('content')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Create Joke</button>
    <a href="{{ route('jokes.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
```

**View Single Joke** - `resources/views/jokes/show.blade.php`:

```html
@extends('layouts.app') @section('content')
<h1>{{ $joke->title }}</h1>
<p>{{ $joke->content }}</p>
<a href="{{ route('jokes.edit', $joke->id) }}" class="btn btn-warning">Edit</a>
<form
    method="POST"
    class="d-inline"
    onsubmit="return confirm('Delete this joke?')"
>
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete</button>
</form>
<a href="{{ route('jokes.index') }}" class="btn btn-secondary">Back</a>
@endsection
```

**Edit Joke** - `resources/views/jokes/edit.blade.php`:

```html
@extends('layouts.app') @section('content')
<h1>Edit Joke</h1>
<form method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Title</label>
        <input
            type="text"
            name="title"
            class="form-control"
            value="{{ old('title', $joke->title) }}"
            required
        />
        @error('title')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="5" required>
{{ old('content', $joke->content) }}</textarea
        >
        @error('content')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Update Joke</button>
    <a href="{{ route('jokes.show', $joke->id) }}" class="btn btn-secondary"
        >Cancel</a
    >
</form>
@endsection
```

### What Views Do:

- Display data to users
- Handle forms for input
- Use Bootstrap for styling
- Show validation errors and success messages

---

## 7. Run & Test Your App

### Step-by-Step:

1. Start server: `php artisan serve`
2. Open browser to `http://localhost:8000`
3. Test all features:
    - View jokes list
    - Add new joke
    - View individual joke
    - Edit joke
    - Delete joke (with confirmation)
    - Try submitting empty forms (see validation)

### Check Routes:

Run `php artisan route:list` to see all available URLs.

---

## Quick Reference Summary

### Commands:

```bash
composer create-project laravel/laravel jokes-app --prefer-dist
cd jokes-app
cp .env.example .env
php artisan key:generate
# DB: DB_CONNECTION=sqlite + touch database/database.sqlite
php artisan make:migration create_jokes_table
php artisan migrate
php artisan make:model Joke
php artisan make:controller JokeController --resource
php artisan serve
```

### Key Files:

- **Migration**: `database/migrations/*_create_jokes_table.php`
- **Model**: `app/Models/Joke.php` (fillable array)
- **Controller**: `app/Http/Controllers/JokeController.php` (CRUD methods)
- **Routes**: `routes/web.php` (resource routes)
- **Views**: `resources/views/jokes/*.blade.php` + layout

### MVC Pattern:

- **Model**: Handles data (Joke.php)
- **View**: Shows UI (Blade templates)
- **Controller**: Manages logic (JokeController.php)

---

## Troubleshooting

### Common Issues:

- **"Command not found"**: Check PHP/Composer installation
- **Permission errors**: Try `sudo` or check folder permissions
- **Blank page**: Check `storage/logs/laravel.log`
- **Database errors**: Ensure `.env` has `DB_CONNECTION=sqlite` and file exists
- **Routes not working**: Run `php artisan route:clear`

### If Stuck:

- Test each step individually
- Check Laravel docs: https://laravel.com/docs
- Search error messages online

---

## Next Steps (Optional)

- Add user authentication
- Create joke categories
- Add search functionality
- Implement pagination
- Build API endpoints
- Add soft deletes

**Congratulations!** You've built a complete Laravel CRUD app. Keep learning and building! 🚀
