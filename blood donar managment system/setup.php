<?php
require_once __DIR__ . '/config/database.php';
$error = '';
$complete = false;
$adminExists = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) $error = 'Enter your name (up to 100 characters).';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 10) $error = 'Choose a password with at least 10 characters.';

    if ($error === '') {
        try {
            $server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            if (!preg_match('/^[a-zA-Z0-9_]+$/', DB_NAME)) throw new RuntimeException('Database name contains unsupported characters.');
            $server->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo->exec("CREATE TABLE IF NOT EXISTS donors (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, age TINYINT UNSIGNED NOT NULL, blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL, phone VARCHAR(20) NOT NULL, city VARCHAR(100) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            $pdo->exec("CREATE TABLE IF NOT EXISTS blood_requests (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, patient_name VARCHAR(100) NOT NULL, blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL, units TINYINT UNSIGNED NOT NULL DEFAULT 1, hospital VARCHAR(150) NOT NULL, city VARCHAR(100) NOT NULL, contact_phone VARCHAR(20) NOT NULL, needed_by DATE NOT NULL, status ENUM('Pending','Contacted','Fulfilled','Closed') NOT NULL DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            $pdo->exec('CREATE TABLE IF NOT EXISTS admins (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
            if ((int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
                $adminExists = true;
                $error = 'An administrator already exists. Use the admin sign-in page instead.';
            } else {
                $statement = $pdo->prepare('INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)');
                $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $complete = true;
            }
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $error = 'Could not connect to MySQL. Check that MySQL is running and review the settings in config/database.php.';
        }
    }
}

if (!$complete && !$adminExists) {
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $adminExists = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = " . $pdo->quote(DB_NAME) . " AND table_name = 'admins'")->fetchColumn() > 0
            && (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
    } catch (Throwable) {
        $adminExists = false;
    }
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#f7f6f2"><title>Set up Bloodline</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="setup-page"><main class="setup-wrap"><a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">+</span><span>bloodline<span class="brand-period">.</span></span></a><div class="setup-content"><p class="eyebrow">FIRST-TIME SETUP</p><?php if ($complete): ?><span class="setup-check">✓</span><h1>You’re all set<span class="brand-period">.</span></h1><p>Your database and admin account are ready. For security, remove or rename <code>setup.php</code> now.</p><a class="button button-primary" href="admin/login.php">Go to admin sign in <span aria-hidden="true">↗</span></a><?php elseif ($adminExists): ?><h1>Already set up<span class="brand-period">.</span></h1><p>An admin account already exists. Sign in to manage the site.</p><a class="button button-primary" href="admin/login.php">Admin sign in <span aria-hidden="true">↗</span></a><?php else: ?><h1>Let’s get started<span class="brand-period">.</span></h1><p>This creates the MySQL database, tables, and your first administrator.</p><?php if ($error): ?><div class="form-errors" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?><form class="form-panel setup-form" method="post" action="setup.php"><label>Admin name<input name="name" maxlength="100" required></label><label>Admin email<input type="email" name="email" maxlength="190" required></label><label>Password <span class="label-hint">10 characters minimum</span><input type="password" name="password" minlength="10" required></label><button class="button button-primary form-submit" type="submit">Create database &amp; admin <span aria-hidden="true">↗</span></button></form><?php endif; ?></div><p class="setup-foot">BLOOD DONOR MANAGEMENT SYSTEM · COLLEGE PROJECT</p></main></body></html>