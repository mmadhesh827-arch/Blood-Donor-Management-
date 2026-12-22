# Blood Donor Management System

A beginner-friendly blood donor directory and request manager built with PHP, MySQL, HTML, CSS, and JavaScript.

## Requirements

- PHP 8.1+ with PDO MySQL enabled
- MySQL 5.7+ or MariaDB 10.3+
- Apache (for example, XAMPP) or PHP's built-in development server

## Run the project

1. Put this folder inside your web server's document root (for XAMPP, `htdocs`).
2. Open `config/database.php` and set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` for your MySQL installation. The defaults are for a typical local XAMPP setup.
3. Start Apache and MySQL.
4. Visit `http://localhost/web%20project/setup.php` (use your actual folder name in the URL).
5. Create the first administrator account. The setup page creates the database and tables for you.
6. After setup completes, remove or rename `setup.php`, then open `index.php`.

## Pages

- `index.php` - project home and donation information
- `register.php` - donor registration
- `search.php` - donor search by blood group and/or city
- `request.php` - submit a blood request
- `admin/login.php` - secure admin sign-in
- `admin/dashboard.php` - activity overview
- `admin/donors.php` - update and delete donor records
- `admin/requests.php` - update request status and delete requests

Admin passwords are stored using PHP's `password_hash()`; database queries use PDO prepared statements. Donor eligibility and emergency care should always be confirmed by qualified medical professionals. This college project is a basic directory and is not a substitute for a hospital or blood bank.