<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'delete') {
        database()->prepare('DELETE FROM donors WHERE id = ?')->execute([$id]);
        setFlash('success', 'Donor record deleted.');
    } elseif ($id && $action === 'update') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $age = filter_var($_POST['age'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 18, 'max_range' => 65]]);
        $group = (string) ($_POST['blood_group'] ?? '');
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        if ($name !== '' && mb_strlen($name) <= 100 && $age !== false && validBloodGroup($group) && validPhone($phone) && $city !== '' && mb_strlen($city) <= 100) {
            database()->prepare('UPDATE donors SET name = ?, age = ?, blood_group = ?, phone = ?, city = ? WHERE id = ?')->execute([$name, $age, $group, $phone, $city, $id]);
            setFlash('success', 'Donor details updated.');
        } else {
            setFlash('error', 'Please enter valid donor details before saving.');
        }
    }
    redirect('donors.php');
}
$donors = database()->query('SELECT * FROM donors ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Manage Donors | Bloodline';
$adminArea = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><aside class="admin-sidebar"><span class="admin-label">WORKSPACE</span><a class="admin-nav" href="dashboard.php"><span>◫</span> Overview</a><a class="admin-nav active" href="donors.php"><span>♡</span> Donors</a><a class="admin-nav" href="requests.php"><span>＋</span> Blood requests</a><div class="sidebar-bottom"><span class="admin-label">SIGNED IN AS</span><strong><?= escape($_SESSION['admin_name'] ?? 'Admin') ?></strong><a class="admin-logout" href="logout.php">Sign out <span aria-hidden="true">↗</span></a></div></aside><div class="admin-content"><div class="admin-page-title"><div><p class="eyebrow">COMMUNITY DIRECTORY</p><h1>Donors</h1><p class="admin-subtitle"><?= count($donors) ?> registered <?= count($donors) === 1 ? 'donor' : 'donors' ?></p></div></div><section class="admin-table-section"><div class="table-scroll"><table><thead><tr><th>Name</th><th>Age</th><th>Blood group</th><th>Phone</th><th>City</th><th>Actions</th></tr></thead><tbody><?php foreach ($donors as $donor): ?><tr><td><?= escape($donor['name']) ?></td><td><?= (int) $donor['age'] ?></td><td><span class="table-blood"><?= escape($donor['blood_group']) ?></span></td><td><a href="tel:<?= escape($donor['phone']) ?>"><?= escape($donor['phone']) ?></a></td><td><?= escape($donor['city']) ?></td><td class="table-actions"><button class="table-action edit-donor" type="button" data-id="<?= (int) $donor['id'] ?>" data-name="<?= escape($donor['name']) ?>" data-age="<?= (int) $donor['age'] ?>" data-group="<?= escape($donor['blood_group']) ?>" data-phone="<?= escape($donor['phone']) ?>" data-city="<?= escape($donor['city']) ?>">Edit</button><form method="post" action="donors.php" data-confirm="Delete this donor record?"><input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $donor['id'] ?>"><input type="hidden" name="action" value="delete"><button class="table-action action-danger" type="submit">Delete</button></form></td></tr><?php endforeach; ?><?php if (!$donors): ?><tr><td class="table-empty" colspan="6">No donors are registered yet.</td></tr><?php endif; ?></tbody></table></div></section></div></section>
<dialog class="edit-dialog" id="edit-dialog"><form class="form-panel" method="post" action="donors.php"><input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>"><input type="hidden" name="id" id="edit-id"><input type="hidden" name="action" value="update"><div class="form-heading"><span>DONOR RECORD</span><h2>Edit donor</h2></div><label>Full name<input name="name" id="edit-name" maxlength="100" required></label><div class="form-row"><label>Age<input type="number" name="age" id="edit-age" min="18" max="65" required></label><label>Blood group<select name="blood_group" id="edit-group" required><?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group): ?><option><?= $group ?></option><?php endforeach; ?></select></label></div><label>Phone<input name="phone" id="edit-phone" maxlength="20" required></label><label>City<input name="city" id="edit-city" maxlength="100" required></label><div class="dialog-actions"><button class="button button-primary" type="submit">Save changes</button><button class="button button-quiet close-dialog" type="button">Cancel</button></div></form></dialog>
<?php require __DIR__ . '/../includes/footer.php'; ?>