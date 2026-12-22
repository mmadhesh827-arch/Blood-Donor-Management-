<?php
require_once __DIR__ . '/includes/functions.php';
$errors = [];
$values = ['name' => '', 'age' => '', 'blood_group' => '', 'phone' => '', 'city' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    foreach ($values as $field => $_) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    if ($values['name'] === '' || mb_strlen($values['name']) > 100) $errors[] = 'Enter your name (up to 100 characters).';
    if (filter_var($values['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 18, 'max_range' => 65]]) === false) $errors[] = 'Donors must be between 18 and 65 years old.';
    if (!validBloodGroup($values['blood_group'])) $errors[] = 'Choose a valid blood group.';
    if (!validPhone($values['phone'])) $errors[] = 'Enter a valid phone number.';
    if ($values['city'] === '' || mb_strlen($values['city']) > 100) $errors[] = 'Enter your city (up to 100 characters).';

    if (!$errors) {
        $statement = database()->prepare('INSERT INTO donors (name, age, blood_group, phone, city) VALUES (?, ?, ?, ?, ?)');
        $statement->execute([$values['name'], (int) $values['age'], $values['blood_group'], $values['phone'], $values['city']]);
        setFlash('success', 'Thank you for registering. You are now part of the donor community.');
        redirect('register.php');
    }
}

$pageTitle = 'Become a Donor | Bloodline';
$activePage = 'register';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">A generous yes can change everything</p><h1>Become a donor<span class="brand-period">.</span></h1><p>Join a community ready to show up when it matters.</p></section>
<section class="form-layout">
    <div class="form-aside"><span class="aside-mark">+</span><h2>Your one act<br>can mean <em>everything.</em></h2><p>We’ll share your details only with people searching for a matching blood group in your city.</p><span class="aside-caption">DONOR REGISTRATION · 01/01</span></div>
    <form class="form-panel" method="post" action="register.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
        <?php if ($errors): ?><div class="form-errors" role="alert"><strong>Please check the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <div class="form-heading"><span>01 / YOUR DETAILS</span><h2>Let’s get to know you</h2></div>
        <label>Full name<input name="name" maxlength="100" value="<?= escape($values['name']) ?>" placeholder="e.g. Maya Sharma" required></label>
        <div class="form-row"><label>Age<input name="age" type="number" min="18" max="65" value="<?= escape($values['age']) ?>" placeholder="18–65" required></label><label>Blood group<select name="blood_group" required><option value="">Select group</option><?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group): ?><option value="<?= $group ?>" <?= $values['blood_group'] === $group ? 'selected' : '' ?>><?= $group ?></option><?php endforeach; ?></select></label></div>
        <label>Phone number<input name="phone" type="tel" maxlength="20" value="<?= escape($values['phone']) ?>" placeholder="+977 98XXXXXXXX" required></label>
        <label>City<input name="city" maxlength="100" value="<?= escape($values['city']) ?>" placeholder="Where are you based?" required></label>
        <button class="button button-primary form-submit" type="submit">Register as a donor <span aria-hidden="true">↗</span></button>
        <p class="form-privacy">By registering, you agree to be contacted about blood donation requests.</p>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>