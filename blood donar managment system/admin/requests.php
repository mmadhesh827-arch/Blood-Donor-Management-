<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'delete') {
        database()->prepare('DELETE FROM blood_requests WHERE id = ?')->execute([$id]);
        setFlash('success', 'Blood request deleted.');
    } elseif ($id && $action === 'status' && in_array($_POST['status'] ?? '', ['Pending', 'Contacted', 'Fulfilled', 'Closed'], true)) {
        database()->prepare('UPDATE blood_requests SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
        setFlash('success', 'Request status updated.');
    }
    redirect('requests.php');
}
$requests = database()->query('SELECT * FROM blood_requests ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Manage Requests | Bloodline';
$adminArea = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><aside class="admin-sidebar"><span class="admin-label">WORKSPACE</span><a class="admin-nav" href="dashboard.php"><span>◫</span> Overview</a><a class="admin-nav" href="donors.php"><span>♡</span> Donors</a><a class="admin-nav active" href="requests.php"><span>＋</span> Blood requests</a><div class="sidebar-bottom"><span class="admin-label">SIGNED IN AS</span><strong><?= escape($_SESSION['admin_name'] ?? 'Admin') ?></strong><a class="admin-logout" href="logout.php">Sign out <span aria-hidden="true">↗</span></a></div></aside><div class="admin-content"><div class="admin-page-title"><div><p class="eyebrow">RESPOND WITH CARE</p><h1>Blood requests</h1><p class="admin-subtitle"><?= count($requests) ?> total requests</p></div></div><section class="admin-table-section"><div class="table-scroll"><table><thead><tr><th>Patient</th><th>Group / units</th><th>Hospital</th><th>City</th><th>Needed by</th><th>Contact</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($requests as $request): ?><tr><td><?= escape($request['patient_name']) ?></td><td><span class="table-blood"><?= escape($request['blood_group']) ?></span> · <?= (int) $request['units'] ?></td><td><?= escape($request['hospital']) ?></td><td><?= escape($request['city']) ?></td><td><?= escape(date('M j, Y', strtotime($request['needed_by']))) ?></td><td><a href="tel:<?= escape($request['contact_phone']) ?>"><?= escape($request['contact_phone']) ?></a></td><td><form method="post" action="requests.php" class="status-form"><input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $request['id'] ?>"><input type="hidden" name="action" value="status"><select name="status" aria-label="Request status" data-auto-submit><?php foreach (['Pending', 'Contacted', 'Fulfilled', 'Closed'] as $status): ?><option <?= $request['status'] === $status ? 'selected' : '' ?>><?= $status ?></option><?php endforeach; ?></select></form></td><td><form method="post" action="requests.php" data-confirm="Delete this blood request?"><input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $request['id'] ?>"><input type="hidden" name="action" value="delete"><button class="table-action action-danger" type="submit">Delete</button></form></td></tr><?php endforeach; ?><?php if (!$requests): ?><tr><td class="table-empty" colspan="8">No blood requests have been submitted yet.</td></tr><?php endif; ?></tbody></table></div></section></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>