<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_login();
$pageTitle = 'Dashboard';

if ($user['role'] === 'admin') {
    $counts = [
        'users' => db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        'properties' => db()->query('SELECT COUNT(*) FROM properties')->fetchColumn(),
        'bookings' => db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    ];
} elseif ($user['role'] === 'owner') {
    $propertiesStatement = db()->prepare('SELECT * FROM properties WHERE owner_id = ? ORDER BY created_at DESC');
    $propertiesStatement->execute([$user['id']]);
    $myProperties = $propertiesStatement->fetchAll();

    $bookingsStatement = db()->prepare(
        'SELECT COUNT(*) FROM bookings b JOIN properties p ON p.id = b.property_id WHERE p.owner_id = ?'
    );
    $bookingsStatement->execute([$user['id']]);
    $bookingCount = $bookingsStatement->fetchColumn();
} else {
    $savedCountStatement = db()->prepare('SELECT COUNT(*) FROM saved_properties WHERE user_id = ?');
    $savedCountStatement->execute([$user['id']]);
    $savedCount = $savedCountStatement->fetchColumn();

    $pendingStatement = db()->prepare("SELECT COUNT(*) FROM bookings WHERE tenant_id = ? AND status = 'pending'");
    $pendingStatement->execute([$user['id']]);
    $pendingCount = $pendingStatement->fetchColumn();

    $bookingStatement = db()->prepare(
        'SELECT b.*, p.title, p.city, p.image_url
         FROM bookings b
         JOIN properties p ON p.id = b.property_id
         WHERE b.tenant_id = ?
         ORDER BY b.created_at DESC
         LIMIT 5'
    );
    $bookingStatement->execute([$user['id']]);
    $myBookings = $bookingStatement->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact dashboard-hero">
    <div>
        <span class="eyebrow"><?= e(ucfirst($user['role'])) ?> dashboard</span>
        <h1>Hello, <?= e($user['name']) ?></h1>
    </div>
    <div class="hero-actions">
        <?php if ($user['role'] === 'owner'): ?>
            <a class="button" href="property-form.php"><i data-lucide="plus"></i>Add Property</a>
        <?php elseif ($user['role'] === 'tenant'): ?>
            <a class="button" href="properties.php"><i data-lucide="search"></i>Find Home</a>
            <a class="button secondary" href="saved-properties.php"><i data-lucide="heart"></i>Saved Homes</a>
        <?php else: ?>
            <a class="button" href="admin.php"><i data-lucide="shield-check"></i>Open Admin</a>
        <?php endif; ?>
    </div>
</section>

<?php if ($user['role'] === 'admin'): ?>
    <section class="stats-grid">
        <article class="stat-card"><i data-lucide="users"></i><strong><?= e($counts['users']) ?></strong><span>Users</span></article>
        <article class="stat-card"><i data-lucide="building-2"></i><strong><?= e($counts['properties']) ?></strong><span>Properties</span></article>
        <article class="stat-card"><i data-lucide="calendar-check"></i><strong><?= e($counts['bookings']) ?></strong><span>Bookings</span></article>
    </section>
<?php elseif ($user['role'] === 'owner'): ?>
    <section class="stats-grid">
        <article class="stat-card"><i data-lucide="building-2"></i><strong><?= e(count($myProperties)) ?></strong><span>My properties</span></article>
        <article class="stat-card"><i data-lucide="calendar-check"></i><strong><?= e($bookingCount) ?></strong><span>Booking requests</span></article>
        <article class="stat-card"><i data-lucide="wallet"></i><strong><?= e(money(array_sum(array_column($myProperties, 'price')))) ?></strong><span>Monthly potential</span></article>
    </section>

    <section class="section-heading tight">
        <div><h2>My Properties</h2></div>
        <a class="text-link" href="bookings.php">Manage bookings <i data-lucide="arrow-right"></i></a>
    </section>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Property</th>
                    <th>City</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myProperties as $property): ?>
                    <tr>
                        <td><?= e($property['title']) ?></td>
                        <td><?= e($property['city']) ?></td>
                        <td><?= e(money($property['price'])) ?></td>
                        <td><span class="badge badge-<?= e(badge_class($property['status'])) ?>"><?= e(ucfirst($property['status'])) ?></span></td>
                        <td class="actions">
                            <a class="icon-button" href="property.php?id=<?= e($property['id']) ?>" aria-label="View"><i data-lucide="eye"></i></a>
                            <a class="icon-button" href="property-form.php?id=<?= e($property['id']) ?>" aria-label="Edit"><i data-lucide="pencil"></i></a>
                            <form method="post" action="property-delete.php" data-confirm="Delete this property?">
                                <input type="hidden" name="id" value="<?= e($property['id']) ?>">
                                <button class="icon-button danger" type="submit" aria-label="Delete"><i data-lucide="trash-2"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <section class="stats-grid">
        <article class="stat-card"><i data-lucide="heart"></i><strong><?= e($savedCount) ?></strong><span>Saved homes</span></article>
        <article class="stat-card"><i data-lucide="clock"></i><strong><?= e($pendingCount) ?></strong><span>Pending visits</span></article>
        <article class="stat-card"><i data-lucide="calendar-check"></i><strong><?= e(count($myBookings)) ?></strong><span>Recent bookings</span></article>
    </section>

    <section class="section-heading tight">
        <div><h2>Recent Booking Requests</h2></div>
        <div class="section-actions">
            <a class="text-link" href="saved-properties.php">Saved homes <i data-lucide="arrow-right"></i></a>
            <a class="text-link" href="bookings.php">View all <i data-lucide="arrow-right"></i></a>
        </div>
    </section>

    <?php if (!$myBookings): ?>
        <div class="empty-state"><i data-lucide="calendar-plus"></i><h2>No bookings yet</h2><p>Browse homes and request a visit.</p></div>
    <?php else: ?>
        <section class="booking-list">
            <?php foreach ($myBookings as $booking): ?>
                <article class="booking-card">
                    <img src="<?= e(property_image($booking['image_url'])) ?>" alt="<?= e($booking['title']) ?>">
                    <div>
                        <h3><?= e($booking['title']) ?></h3>
                        <p><?= e($booking['city']) ?> | Visit on <?= e(date('d M Y', strtotime($booking['visit_date']))) ?></p>
                    </div>
                    <span class="badge badge-<?= e(badge_class($booking['status'])) ?>"><?= e(ucfirst($booking['status'])) ?></span>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>