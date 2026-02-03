<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Jokes App - Laravel CRUD Application

A modern Laravel-based CRUD application for managing jokes. This project demonstrates fundamental concepts of Laravel including routing, models, migrations, and views.

## Project Overview

The Jokes App is a full-featured web application that allows users to:

- **Create** new jokes with title and content
- **Read** view all jokes and individual joke details
- **Update** edit existing jokes
- **Delete** remove jokes from the database

This is a beginner-friendly project perfect for learning Laravel's core concepts and best practices in web application development.

## Project Architecture

### Directory Structure

```
jokes-app/
├── app/
│   ├── Http/
│   │   └── Controllers/          # Application controllers
│   │       └── JokeController    # Handles all joke operations
│   └── Models/
│       └── Joke.php              # Joke model for database interaction
├── database/
│   ├── migrations/               # Database schema migrations
│   │   └── *_create_jokes_table.php
│   ├── factories/                # Model factories for testing
│   └── seeders/                  # Database seeders
├── resources/
│   ├── views/                    # Blade templates
│   │   ├── layouts/              # Layout templates
│   │   └── jokes/                # Joke-related views
│   ├── css/                      # Stylesheets
│   └── js/                       # JavaScript files
├── routes/
│   └── web.php                   # Web routes (CRUD endpoints)
├── public/                       # Public assets
├── config/                       # Configuration files
└── storage/                      # Logs, cache, sessions
```

### Technology Stack

- **Backend**: Laravel (PHP Framework)
- **Database**: SQLite (or configurable)
- **Frontend**: Blade Templates (Laravel's templating engine)
- **Build Tool**: Vite

### Key Components

1. **Models**: `Joke` model for database queries and relationships
2. **Controllers**: `JokeController` handling all CRUD operations
3. **Migrations**: Database schema for the jokes table
4. **Routes**: RESTful routes for standard CRUD operations
5. **Views**: Blade templates for user interface

## Getting Started

### Prerequisites

- PHP ≥ 8.1
- Composer
- Node.js (for frontend assets)

### Installation

1. Clone or navigate to the project directory:

```bash
cd jokes-app
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install JavaScript dependencies:

```bash
npm install
```

4. Copy environment file:

```bash
cp .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Run database migrations:

```bash
php artisan migrate
```

### Running the Project

#### Development Server

Start the Laravel development server:

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

In a separate terminal, start the Vite development server for asset compilation:

```bash
npm run dev
```

#### Production Build

Build assets for production:

```bash
npm run build
```

### Database Configuration

By default, this project uses SQLite. The database file is located at `database/database.sqlite`.

To use a different database, edit the `.env` file:

- Change `DB_CONNECTION` to your preferred database
- Update corresponding `DB_*` variables

## Learning Resources

### Official Documentation

- **[Laravel Documentation](https://laravel.com/docs)** - Comprehensive official docs
- **[Laravel Learn](https://laravel.com/learn)** - Interactive learning platform

### Video Tutorials

- **[Laracasts](https://laracasts.com)** - Video tutorials on Laravel, PHP, testing, and JavaScript

### Key Concepts to Learn

- [Routing](https://laravel.com/docs/routing) - URL routes and controllers
- [Eloquent ORM](https://laravel.com/docs/eloquent) - Database queries and models
- [Migrations](https://laravel.com/docs/migrations) - Database schema management
- [Blade Templates](https://laravel.com/docs/blade) - View templating
- [Resource Controllers](https://laravel.com/docs/controllers#resource-controllers) - RESTful controllers

### Related Documentation Files

- [INSTRUCTION.md](./INSTRUCTION.md) - Detailed step-by-step guide for building this project

## Contributing

This is a learning project. Feel free to extend it with new features such as:

- User authentication
- Joke categories or tags
- Ratings or comments
- Search functionality
- API endpoints

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
