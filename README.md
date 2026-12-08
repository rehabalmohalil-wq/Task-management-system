# Task Manager

A bilingual (English/Arabic) task management web application built with PHP, MySQL, HTML, and CSS. This is a personal learning project developed and tested locally with XAMPP.

## Features
- User registration, login, and logout
- Each user can access and manage only their own tasks
- Create, view, edit, delete, and update task status
- Optional task descriptions and due dates
- English/Arabic language switch with RTL support
- Password hashing, prepared SQL statements, output escaping, and CSRF tokens

## Requirements
- XAMPP (Apache, PHP, and MySQL)
- PHP with PDO MySQL enabled

## Local installation (XAMPP)
1. Copy the `task-manager` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql` into MySQL.
5. Confirm that `config/database.php` contains the correct local database settings. The default XAMPP setup commonly uses `root` with an empty password.
6. Open `http://localhost/task-manager/`.
7. Register an account and start adding tasks.

## GitHub setup
- `config/database.php` is intentionally excluded by `.gitignore` because it contains environment-specific database settings.
- For a fresh clone, copy `config/database.example.php` to `config/database.php` and update the values for your environment.
- Never commit production passwords, API keys, or private credentials.

## Project status
Completed as a local learning project. The source code is being studied and reviewed as part of the learning process. Public production deployment requires additional configuration and testing.

## Before public deployment
Configure HTTPS, production database credentials, secure session cookie settings, error logging, backups, and server-level protections. Test the application in the actual hosting environment before using it with real users.
