<?php
require_once __DIR__ . '/includes/functions.php';
$errors = [];
$values = ['patient_name' => '', 'blood_group' => '', 'units' => '1', 'hospital' => '', 'city' => '', 'contact_phone' => '', 'needed_by' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    foreach ($values as $field => $_) $values[$field] = trim((string) ($_POST[$field] ?? ''));
    if ($values['patient_name'] === '' || mb_strlen($values['patient_name']) > 100) $errors[] = 'Enter the patient name (up to 100 characters).';
    if (!validBloodGroup($values['blood_group'])) $errors[] = 'Choose a valid blood group.';
    if (filter_var($values['units'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) === false) $errors[] = 'Units must be between 1 and 20.';
    if ($values['hospital'] === '' || mb_strlen($values['hospital']) > 150) $errors[] = 'Enter the hospital name (up to 150 characters).';
    if ($values['city'] === '' || mb_strlen($values['city']) > 100) $errors[] = 'Enter the hospital city (up to 100 characters).';
    if (!validPhone($values['contact_phone'])) $errors[] = 'Enter a valid contact phone number.';
    $neededDate = DateTime::createFromFormat('Y-m-d', $values['needed_by']);
    if (!$neededDate || $neededDate->format('Y-m-d') !== $values['needed_by']) $errors[] = 'Choose a valid date for the request.';

    if (!$errors) {
        $statement = database()->prepare('INSERT INTO blood_requests (patient_name, blood_group, units, hospital, city, contact_phone, needed_by) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $statement->execute([$values['patient_name'], $values['blood_group'], (int) $values['units'], $values['hospital'], $values['city'], $values['contact_phone'], $values['needed_by']]);
        setFlash('success', 'Your blood request has been submitted. The community will be notified.');
        redirect('request.php');
    }
}

$pageTitle = 'Request Blood | Bloodline';
$activePage = 'request';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">We’re here for you</p><h1>Request blood<span class="brand-period">.</span></h1><p>Share a few details. Every request is reviewed by our team.</p></section>
<section class="request-layout">
    <div class="request-aside"><span class="request-tag">NEED HELP RIGHT NOW?</span><h2>Let’s get the<br>right help <em>moving.</em></h2><p>Include the hospital and city where blood is needed. This helps us connect your request with nearby donors.</p><div class="emergency-note"><span>!</span><p>For a medical emergency, contact your local emergency services or hospital directly.</p></div></div>
    <form class="form-panel request-form" method="post" action="request.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
        <?php if ($errors): ?><div class="form-errors" role="alert"><strong>Please check the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <div class="form-heading"><span>01 / REQUEST DETAILS</span><h2>Who needs help?</h2></div>
        <label>Patient name<input name="patient_name" maxlength="100" value="<?= escape($values['patient_name']) ?>" required></label>
        <div class="form-row"><label>Blood group<select name="blood_group" required><option value="">Select group</option><?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group): ?><option value="<?= $group ?>" <?= $values['blood_group'] === $group ? 'selected' : '' ?>><?= $group ?></option><?php endforeach; ?></select></label><label>Units needed<input type="number" name="units" min="1" max="20" value="<?= escape($values['units']) ?>" required></label></div>
        <label>Hospital name<input name="hospital" maxlength="150" value="<?= escape($values['hospital']) ?>" required></label>
        <div class="form-row"><label>City<input name="city" maxlength="100" value="<?= escape($values['city']) ?>" required></label><label>Needed by<input type="date" name="needed_by" min="<?= date('Y-m-d') ?>" value="<?= escape($values['needed_by']) ?>" required></label></div>
        <label>Contact phone<input name="contact_phone" type="tel" maxlength="20" value="<?= escape($values['contact_phone']) ?>" required></label>
        <button class="button button-primary form-submit" type="submit">Submit blood request <span aria-hidden="true">↗</span></button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>