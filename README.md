# Solo Staff — Employee Management System

A secure, administrator-only employee management web application built with Laravel. Solo Staff allows administrators to manage employee records and departments through a clean, responsive interface.

## Features

### Administrator Authentication

- Secure administrator login and logout
- Protected dashboard and management routes
- Login rate limiting
- Session regeneration and invalidation
- No public administrator registration
- Command-line administrator account creation

### Employee Management

- Create, view, update, and delete employee records
- Unique employee codes and email addresses
- Employee search by code, name, email, and job title
- Filter by department, employment type, and employment status
- Paginated employee listings
- Input validation and data normalization
- Optional department, phone number, and address

### Department Management

- Create, view, update, and delete departments
- Unique department names and codes
- Search departments
- Display employee counts
- View employees assigned to each department
- Preserve employee records when a department is deleted by clearing their department assignment

## Technology Stack

- **Backend:** PHP 8.5, Laravel 13
- **Frontend:** Blade, Tailwind CSS 4, JavaScript
- **Database:** MySQL / MariaDB
- **Build tools:** Vite, Node.js, npm
- **Testing:** Pest / PHPUnit

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Ka-tech224/PRODIGY_FS_02.git
cd PRODIGY_FS_02
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prodigy_fs_02
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Create the database before running migrations.

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Create an administrator

```bash
php artisan admin:create
```

Follow the prompts to create your administrator account.

### 6. Build frontend assets

```bash
npm run build
```

### 7. Start the application

```bash
php artisan serve
```

Open the local URL displayed in your terminal and sign in using your administrator credentials.

## Running Tests

Run the complete automated test suite:

```bash
php artisan test
```

The project includes tests for authentication, administrator creation, employee management, department management, validation, search, filtering, pagination, and security-related behavior.

The test environment uses an in-memory SQLite database.

**Latest test results:** 126 tests passed, with 486 assertions.

## Security

- Authentication-protected management routes
- Server-side request validation
- Unique employee codes and email addresses
- Login rate limiting
- CSRF protection
- Secure password hashing
- Escaped user-provided content
- Environment secrets excluded from version control

## Project Structure

```text
app/
├── Console/
│   └── Commands/
├── Http/
│   ├── Controllers/
│   └── Requests/
└── Models/

database/
├── migrations/
└── factories/

resources/
└── views/
    ├── auth/
    ├── components/
    ├── departments/
    ├── employees/
    └── dashboard.blade.php

routes/
└── web.php

tests/
├── Feature/
└── Unit/
```

## Internship Project

**Internship:** Prodigy InfoTech — Full Stack Web Development

**Task:** PRODIGY_FS_02 — Employee Management System

**Developer:** Kaleab Yoseph

**GitHub:** [Ka-tech224](https://github.com/Ka-tech224)

---

Built as part of the Prodigy InfoTech Full Stack Web Development Internship, November 2026.
