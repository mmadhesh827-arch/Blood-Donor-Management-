<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = database()->prepare('SELECT id, name, password_hash FROM admins WHERE email = ? LIMIT 1');
    $statement->execute([$email]);
    $admin = $statement->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('dashboard.php');
    }
    $error = 'The email or password was not recognized.';
}
$pageTitle = 'Admin Sign In | Bloodline';
$adminArea = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-login-wrap"><div class="admin-login-art"><span class="admin-art-cross">+</span><p class="eyebrow">BLOODLINE / ADMIN</p><h1>Good work<br>happens <em>together.</em></h1><p>Manage donors and respond to requests from your community.</p></div><form class="form-panel login-form" method="post" action="login.php"><input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>"><div class="form-heading"><span>SECURE AREA</span><h2>Admin sign in</h2></div><?php if ($error): ?><div class="form-errors" role="alert"><?= escape($error) ?></div><?php endif; ?><label>Email address<input type="email" name="email" autocomplete="username" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="button button-primary form-submit" type="submit">Sign in <span aria-hidden="true">↗</span></button><p class="form-privacy">Create the first admin account using <a href="../setup.php">the setup page</a>.</p></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>