<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$counts = database()->query("SELECT (SELECT COUNT(*) FROM donors) AS donors, (SELECT COUNT(*) FROM blood_requests WHERE status = 'Pending') AS pending, (SELECT COUNT(*) FROM blood_requests) AS requests")->fetch();
$recent = database()->query('SELECT id, patient_name, blood_group, city, needed_by, status FROM blood_requests ORDER BY created_at DESC LIMIT 6')->fetchAll();
$pageTitle = 'Admin Dashboard | Bloodline';
$adminArea = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell">
    <aside class="admin-sidebar"><span class="admin-label">WORKSPACE</span><a class="admin-nav active" href="dashboard.php"><span>◫</span> Overview</a><a class="admin-nav" href="donors.php"><span>♡</span> Donors</a><a class="admin-nav" href="requests.php"><span>＋</span> Blood requests</a><div class="sidebar-bottom"><span class="admin-label">SIGNED IN AS</span><strong><?= escape($_SESSION['admin_name'] ?? 'Admin') ?></strong><a class="admin-logout" href="logout.php">Sign out <span aria-hidden="true">↗</span></a></div></aside>
    <div class="admin-content"><div class="admin-page-title"><div><p class="eyebrow">YOUR COMMUNITY AT A GLANCE</p><h1>Good morning, <?= escape($_SESSION['admin_name'] ?? 'Admin') ?>.</h1></div><a class="button button-primary" href="requests.php">Review requests <span aria-hidden="true">↗</span></a></div>
        <div class="stat-grid"><article class="stat-card"><span class="stat-label">REGISTERED DONORS</span><strong><?= (int) $counts['donors'] ?></strong><span class="stat-foot">People ready to give</span></article><article class="stat-card stat-card-accent"><span class="stat-label">PENDING REQUESTS</span><strong><?= (int) $counts['pending'] ?></strong><span class="stat-foot">Need your attention</span></article><article class="stat-card"><span class="stat-label">TOTAL REQUESTS</span><strong><?= (int) $counts['requests'] ?></strong><span class="stat-foot">All time</span></article></div>
        <section class="admin-table-section"><div class="table-heading"><div><span class="admin-label">LATEST ACTIVITY</span><h2>Recent blood requests</h2></div><a class="text-link" href="requests.php">View all <span aria-hidden="true">→</span></a></div><div class="table-scroll"><table><thead><tr><th>Patient</th><th>Blood group</th><th>City</th><th>Needed by</th><th>Status</th></tr></thead><tbody><?php foreach ($recent as $request): ?><tr><td><?= escape($request['patient_name']) ?></td><td><span class="table-blood"><?= escape($request['blood_group']) ?></span></td><td><?= escape($request['city']) ?></td><td><?= escape(date('M j, Y', strtotime($request['needed_by']))) ?></td><td><span class="status-pill status-<?= strtolower(escape($request['status'])) ?>"><?= escape($request['status']) ?></span></td></tr><?php endforeach; ?><?php if (!$recent): ?><tr><td class="table-empty" colspan="5">No blood requests have been submitted yet.</td></tr><?php endif; ?></tbody></table></div></section>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>