
# ConfHub — Conference Management System

ConfHub is a web application for discovering conferences,
exploring speakers, viewing schedules and booking event tickets.

## Features

- User registration and authentication
- Personal profile management
- Conference search, filtering and sorting
- Conference details and event schedules
- Ticket booking and cancellation
- Conference reviews and ratings
- Administrator dashboard
- Conference management (CRUD)
- Event analytics and statistics
- Responsive design

## Technologies

- HTML5
- CSS3
- JavaScript
- PHP 8.1+
- MySQL
- AJAX and JSON
- PDO

## Installation

1. Install XAMPP with the PDO MySQL and mbstring extensions.
2. Copy the project folder to:

   `C:\xampp\htdocs\ConfHub_Endterm`

3. Start Apache and MySQL in XAMPP.
4. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

5. Import `database/schema.sql`.
6. Select the `confhub` database.
7. Import `database/seed.sql`.
8. Check the database connection in `includes/config.php`.
9. Open the website:

   `http://localhost/ConfHub_Endterm/`

## Demo Accounts

To create demo accounts, run the following commands:

```bat
cd C:\xampp\htdocs\ConfHub_Endterm
C:\xampp\php\php.exe database\create_demo_users.php
```

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@confhub.test | Admin1234 |
| User | student1@confhub.test | Student1234 |

Demo accounts are intended for local testing only.

## Project Structure

- `api/` — AJAX and JSON endpoints.
- `css/` — Website styles.
- `database/` — Database schema, seed data and SQL queries.
- `includes/` — Database connection and PHP functions.
- `js/` — JavaScript functionality.
- `tests/` — Application test cases.

## Database

The application uses nine related tables:

- users
- categories
- venues
- speakers
- conferences
- conference_speakers
- sessions
- registrations
- feedback

## Security

- Password hashing
- Prepared SQL statements
- Session management
- Role-based access control
- Input validation
- XSS protection
- CSRF protection
- Database transactions

## Testing

The file `tests/test_cases.md` contains 20 manual
test cases covering application functionality,
validation and user permissions.

## Deployment

The project can be run locally using XAMPP.
Public deployment requires a PHP and MySQL server,
HTTPS and secure database credentials.

Remove demo accounts and the demo account creation
script before public deployment.
