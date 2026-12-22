<?php
$pageTitle = $pageTitle ?? 'Bloodline | Community Donor Network';
$activePage = $activePage ?? '';
$adminArea = $adminArea ?? false;
$basePath = $adminArea ? '../' : '';
$flash = getFlash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f2">
    <title><?= escape($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
    <script src="<?= $basePath ?>assets/js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= $basePath ?>index.php" aria-label="Bloodline home">
        <span class="brand-mark" aria-hidden="true">+</span>
        <span>bloodline<span class="brand-period">.</span></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
        <span></span><span></span>
    </button>
    <nav class="main-nav" aria-label="Main navigation">
        <a class="<?= $activePage === 'home' ? 'is-active' : '' ?>" href="<?= $basePath ?>index.php">Home</a>
        <a class="<?= $activePage === 'search' ? 'is-active' : '' ?>" href="<?= $basePath ?>search.php">Find a donor</a>
        <a class="<?= $activePage === 'request' ? 'is-active' : '' ?>" href="<?= $basePath ?>request.php">Blood request</a>
        <a class="nav-donate <?= $activePage === 'register' ? 'is-active' : '' ?>" href="<?= $basePath ?>register.php">Become a donor <span aria-hidden="true">↗</span></a>
    </nav>
</header>
<main>
    <?php if ($flash): ?>
        <div class="flash-message flash-<?= escape($flash['type']) ?>" role="status"><?= escape($flash['message']) ?></div>
    <?php endif; ?>