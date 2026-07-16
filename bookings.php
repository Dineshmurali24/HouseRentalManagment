<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_login();
$pageTitle = 'Bookings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($user['role'], ['owner', 'admin'], true) && in_array($status, ['approved', 'rejected', 'cancelled'], true)) {
        $sql = 'UPDATE bookings b JOIN properties p ON p.id = b.property_id SET b.status = ? WHERE b.id = ?';
        $params = [$status, $bookingId];

        if ($user['role'] === 'owner') {
            $sql .= ' AND p.owner_id = ?';
            $params[] = $user['id'];
        }

        $statement = db()->prepare($sql);
        $statement->execute($params);
        set_flash('Booking status updated.');
    } elseif ($user['role'] === 'tenant' && $status === 'cancelled') {
        $statement = db()->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND tenant_id = ? AND status IN ('pending', 'approved')");
        $statement->execute([$bookingId, $user['id']]);
        set_flash('Booking request cancelled.');
    }

    redirect('bookings.php');
}

if ($user['role'] === 'tenant') {
    $statement = db()->prepare(
        'SELECT b.*, p.title, p.city, p.image_url, p.price, u.name AS owner_name
         FROM bookings b
         JOIN properties p ON p.id = b.property_id
         JOIN users u ON u.id = p.owner_id
         WHERE b.tenant_id = ?
         ORDER BY b.created_at DESC'
    );
    $statement->execute([$user['id']]);
} elseif ($user['role'] === 'owner') {
    $statement = db()->prepare(
        'SELECT b.*, p.title, p.city, p.image_url, p.price, u.name AS tenant_name, u.email AS tenant_email, u.phone AS tenant_phone
         FROM bookings b
         JOIN properties p ON p.id = b.property_id
         JOIN users u ON u.id = b.tenant_id
         WHERE p.owner_id = ?
         ORDER BY b.created_at DESC'
    );
    $statement->execute([$user['id']]);
} else {
    $statement = db()->query(
        'SELECT b.*, p.title, p.city, p.image_url, p.price, tenant.name AS tenant_name, owner.name AS owner_name
         FROM bookings b
         JOIN properties p ON p.id = b.property_id
         JOIN users tenant ON tenant.id = b.tenant_id
         JOIN users owner ON owner.id = p.owner_id
         ORDER BY b.created_at DESC'
    );
}

$bookings = $statement->fetchAll();
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact">
    <div>
        <span class="eyebrow">Rental visits</span>
        <h1>Bookings</h1>
    </div>
</section>

<?php if (!$bookings): ?>
    <div class="empty-state"><i data-lucide="calendar-x"></i><h2>No bookings found</h2><p>Booking requests will appear here.</p></div>
<?php else: ?>
    <section class="booking-list expanded">
        <?php foreach ($bookings as $booking): ?>
            <article class="booking-card">
                <img src="<?= e(property_image($booking['image_url'])) ?>" alt="<?= e($booking['title']) ?>">
                <div class="booking-info">
                    <h3><?= e($booking['title']) ?></h3>
                    <p><?= e($booking['city']) ?> | <?= e(money($booking['price'])) ?>/month</p>
                    <p>Visit date: <?= e(date('d M Y', strtotime($booking['visit_date']))) ?></p>
                    <?php if ($user['role'] === 'tenant'): ?>
                        <p>Owner: <?= e($booking['owner_name']) ?></p>
                    <?php elseif ($user['role'] === 'owner'): ?>
                        <p>Tenant: <?= e($booking['tenant_name']) ?> | <?= e($booking['tenant_phone'] ?: $booking['tenant_email']) ?></p>
                    <?php else: ?>
                        <p>Tenant: <?= e($booking['tenant_name']) ?> | Owner: <?= e($booking['owner_name']) ?></p>
                    <?php endif; ?>
                    <?php if ($booking['message']): ?>
                        <p class="message-box"><?= e($booking['message']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="booking-actions">
                    <span class="badge badge-<?= e(badge_class($booking['status'])) ?>"><?= e(ucfirst($booking['status'])) ?></span>
                    <?php if (in_array($user['role'], ['owner', 'admin'], true) && $booking['status'] === 'pending'): ?>
                        <form method="post">
                            <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                            <input type="hidden" name="status" value="approved">
                            <button class="button small" type="submit"><i data-lucide="check"></i>Approve</button>
                        </form>
                        <form method="post">
                            <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                            <input type="hidden" name="status" value="rejected">
                            <button class="button small ghost" type="submit"><i data-lucide="x"></i>Reject</button>
                        </form>
                    <?php elseif ($user['role'] === 'tenant' && in_array($booking['status'], ['pending', 'approved'], true)): ?>
                        <form method="post" data-confirm="Cancel this booking request?">
                            <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                            <input type="hidden" name="status" value="cancelled">
                            <button class="button small ghost" type="submit"><i data-lucide="calendar-x"></i>Cancel</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>