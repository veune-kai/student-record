# Student Record System

This repository has been converted from plain PHP into a Laravel application.

## Stack

- Laravel 13
- PHP 8.3
- MySQL database: `school_db`

## Features

- User registration
- User login and logout
- Student create, read, update, and delete

## Run with Laragon

Place the project in `C:\laragon\www` and start Laragon, then open:

- `http://student-record-system.test`

## Run with Git Bash or terminal

From the project root:

```bash
php artisan serve
```

Then open:

- `http://127.0.0.1:8000`

## Database

Default environment values are configured for:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `school_db`
- Username: `root`
- Password: empty

Run migrations with:

```bash
php artisan migrate
```

## Legacy source

The original plain PHP files are preserved in the `legacy/` folder for reference.
