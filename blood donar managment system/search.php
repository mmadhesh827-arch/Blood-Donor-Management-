<?php
require_once __DIR__ . '/includes/functions.php';
$group = trim((string) ($_GET['blood_group'] ?? ''));
$city = trim((string) ($_GET['city'] ?? ''));
$donors = [];
$searched = $group !== '' || $city !== '';

if ($searched) {
    $conditions = [];
    $parameters = [];
    if ($group !== '' && validBloodGroup($group)) { $conditions[] = 'blood_group = ?'; $parameters[] = $group; }
    if ($city !== '') { $conditions[] = 'city LIKE ?'; $parameters[] = '%' . $city . '%'; }
    if ($conditions) {
        $query = 'SELECT name, blood_group, phone, city FROM donors WHERE ' . implode(' AND ', $conditions) . ' ORDER BY created_at DESC';
        $statement = database()->prepare($query);
        $statement->execute($parameters);
        $donors = $statement->fetchAll();
    }
}

$pageTitle = 'Find a Donor | Bloodline';
$activePage = 'search';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">People ready to help, closer than you think</p><h1>Find a donor<span class="brand-period">.</span></h1><p>Search registered donors by blood group and city.</p></section>
<section class="search-area">
    <form class="search-form" method="get" action="search.php">
        <label>Blood group<select name="blood_group"><option value="">Any blood group</option><?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $option): ?><option value="<?= $option ?>" <?= $group === $option ? 'selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></label>
        <label>City<input name="city" value="<?= escape($city) ?>" maxlength="100" placeholder="Enter a city"></label>
        <button class="button button-primary" type="submit">Search donors <span aria-hidden="true">⌕</span></button>
    </form>
    <?php if ($searched): ?>
        <div class="results-heading"><h2><?= count($donors) ?> <?= count($donors) === 1 ? 'donor' : 'donors' ?> found</h2><span>Matching your search</span></div>
        <?php if ($donors): ?><div class="donor-grid"><?php foreach ($donors as $donor): ?><article class="donor-card"><div class="donor-card-top"><span class="blood-badge"><?= escape($donor['blood_group']) ?></span><span class="donor-status"><i></i> Registered donor</span></div><h3><?= escape($donor['name']) ?></h3><p class="donor-city"><span aria-hidden="true">⌖</span> <?= escape($donor['city']) ?></p><a class="donor-contact" href="tel:<?= escape(preg_replace('/[^0-9+]/', '', $donor['phone'])) ?>">Call donor <span aria-hidden="true">↗</span></a></article><?php endforeach; ?></div>
        <?php else: ?><div class="empty-state"><span aria-hidden="true">⌕</span><h3>No donors found yet</h3><p>Try another city or blood group, or ask someone to register.</p><a class="text-link" href="register.php">Become the first donor <span aria-hidden="true">→</span></a></div><?php endif; ?>
    <?php else: ?><div class="search-hint"><span class="hint-symbol">⌕</span><div><strong>Start with what you know.</strong><p>Choose a blood group, enter a city, or search using just one.</p></div></div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>