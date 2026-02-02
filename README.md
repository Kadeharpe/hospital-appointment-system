# Hospital Appointment Management System

A PHP/MySQL web application that allows patients to register, log in, and manage hospital appointments.

## Features
- User registration and login with session management
- Book, view, edit, and delete appointments
- Doctor selection via dropdown
- SQL JOIN queries for appointment display
- Responsive dashboard UI

## Technologies
- PHP
- MySQL
- HTML/CSS
- Bootstrap
- XAMPP

## Setup Instructions
1. Install XAMPP
2. Place project folder in `htdocs`
3. Import `hospital_system.sql` into phpMyAdmin
4. Copy `config/db.example.php` to `config/db.php`
5. Update database credentials if needed
6. Start Apache and MySQL
7. Visit `http://localhost/hospital_appointments/login.php`

## Database
- Uses MySQL with relational tables
- Includes foreign keys and JOIN queries
