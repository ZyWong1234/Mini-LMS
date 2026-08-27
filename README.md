# Mini-LMS — Laravel + Filament

A simple education platform (Moodle-style) built with Laravel and the Filament
admin panel. Admins manage courses, lessons, and students; students log into
their own panel to view the courses they're enrolled in.

## Features
- **Admin panel** (`/admin`) — full CRUD for Courses, Lessons, and Students
- **Course → Lessons** (one-to-many) and **Courses ↔ Students** (many-to-many) relationships
- **Public course listing** (`/courses`) — browse published courses and their lessons
- **Student panel** (`/student`) — students log in and see only their enrolled courses (read-only)

## Requirements
- PHP 8.2+ (with `intl`, `pdo_pgsql`, `pgsql` extensions enabled)
- Composer
- Node.js + npm
- PostgreSQL

## Setup

1. **Clone and enter the project**
```bash
   git clone https://github.com/ZyWong1234/Mini-LMS.git
   cd Mini-LMS
```

2. **Install dependencies**
```bash
   composer install
   npm install
```

3. **Create your environment file**
```bash
   cp .env.example .env
   php artisan key:generate
```

4. **Create the database**
   In PostgreSQL (or DBeaver), create an empty database named `myapp`.

5. **Configure the database** in `.env`:
```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=myapp
   DB_USERNAME=postgres
   DB_PASSWORD=your_postgres_password
```

6. **Run the migrations**
```bash
   php artisan migrate
```

7. **Create an admin user**
```bash
   php artisan make:filament-user
```
   Enter a name, email, and password when prompted. Use these to log in at `/admin`.

8. **Start the server**
```bash
   php artisan serve
```

## Usage
- Admin panel: http://127.0.0.1:8000/admin
- Public courses: http://127.0.0.1:8000/courses
- Student panel: http://127.0.0.1:8000/student

To create a student login: in the admin panel, go to **Students → New Student**
and set a password. The student can then log in at `/student` with that email
and password. Only courses they're enrolled in will appear.

## Tech Stack
- Laravel 12
- Filament 4
- PostgreSQL