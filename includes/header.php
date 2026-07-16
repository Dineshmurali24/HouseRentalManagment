<?php
$user = current_user();
$flash = get_flash();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php" aria-label="SmartRent home">
        <span class="brand-mark"><i data-lucide="building-2"></i></span>
        <span><?= e(APP_NAME) ?></span>
    </a>

    <button class="icon-button nav-toggle" type="button" aria-label="Open menu" data-nav-toggle>
        <i data-lucide="menu"></i>
    </button>

    <nav class="nav" data-nav>
        <a href="index.php">Home</a>
        <a href="properties.php">Properties</a>
        <a class="demo-link" href="demo-tour.php"><i data-lucide="presentation"></i>Demo Tour</a>
        <?php if ($user): ?>
            <a href="dashboard.php">Dashboard</a>
            <?php if ($user['role'] === 'tenant'): ?>
                <a href="saved-properties.php">Saved</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'owner' || $user['role'] === 'admin'): ?>
                <a href="property-form.php">Add Property</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="bookings.php">Bookings</a>
            <a class="nav-user" href="dashboard.php"><?= e($user['name']) ?></a>
            <a class="button small ghost" href="logout.php"><i data-lucide="log-out"></i>Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a class="button small" href="register.php"><i data-lucide="user-plus"></i>Register</a>
        <?php endif; ?>
        <button class="icon-button theme-toggle" type="button" aria-label="Toggle theme" data-theme-toggle>
            <i data-lucide="sun"></i>
        </button>
    </nav>
</header>

<?php if ($flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>

<main>