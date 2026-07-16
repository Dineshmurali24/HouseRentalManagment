<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['admin']);
$pageTitle = 'Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'property_status') {
        $propertyId = (int) ($_POST['property_id'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if (in_array($status, ['active', 'booked', 'unavailable'], true)) {
            $statement = db()->prepare('UPDATE properties SET status = ? WHERE id = ?');
            $statement->execute([$status, $propertyId]);
            set_flash('Property status updated.');
        }
    } elseif ($action === 'user_role') {
        $accountId = (int) ($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? 'tenant';

        if ($accountId !== (int) $user['id'] && in_array($role, ['admin', 'owner', 'tenant'], true)) {
            $statement = db()->prepare('UPDATE users SET role = ? WHERE id = ?');
            $statement->execute([$role, $accountId]);
            set_flash('User role updated.');
        } else {
            set_flash('You cannot change your own admin role here.', 'warning');
        }
    } elseif ($action === 'delete_user') {
        $accountId = (int) ($_POST['user_id'] ?? 0);

        if ($accountId !== (int) $user['id']) {
            $statement = db()->prepare('DELETE FROM users WHERE id = ?');
            $statement->execute([$accountId]);
            set_flash('User and related records deleted.');
        } else {
            set_flash('You cannot delete your own admin account.', 'warning');
        }
    } elseif ($action === 'booking_status') {
        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';

        if (in_array($status, ['pending', 'approved', 'rejected', 'cancelled'], true)) {
            $statement = db()->prepare('UPDATE bookings SET status = ? WHERE id = ?');
            $statement->execute([$status, $bookingId]);
            set_flash('Booking status updated.');
        }
    }

    redirect('admin.php');
}

$counts = [
    'users' => db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'owners' => db()->query("SELECT COUNT(*) FROM users WHERE role = 'owner'")->fetchColumn(),
    'tenants' => db()->query("SELECT COUNT(*) FROM users WHERE role = 'tenant'")->fetchColumn(),
    'properties' => db()->query('SELECT COUNT(*) FROM properties')->fetchColumn(),
    'bookings' => db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'pending' => db()->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    'saved' => db()->query('SELECT COUNT(*) FROM saved_properties')->fetchColumn(),
];

$users = db()->query('SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC LIMIT 20')->fetchAll();
$properties = db()->query(
    'SELECT p.*, u.name AS owner_name
     FROM properties p
     JOIN users u ON u.id = p.owner_id
     ORDER BY p.created_at DESC
     LIMIT 20'
)->fetchAll();
$bookings = db()->query(
    'SELECT b.*, p.title, p.city, tenant.name AS tenant_name, owner.name AS owner_name
     FROM bookings b
     JOIN properties p ON p.id = b.property_id
     JOIN users tenant ON tenant.id = b.tenant_id
     JOIN users owner ON owner.id = p.owner_id
     ORDER BY b.created_at DESC
     LIMIT 20'
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact dashboard-hero">
    <div>
        <span class="eyebrow">System control</span>
        <h1>Admin Dashboard</h1>
    </div>
</section>

<section class="stats-grid admin-stats">
    <article class="stat-card"><i data-lucide="users"></i><strong><?= e($counts['users']) ?></strong><span>Users</span></article>
    <article class="stat-card"><i data-lucide="briefcase-business"></i><strong><?= e($counts['owners']) ?></strong><span>Owners</span></article>
    <article class="stat-card"><i data-lucide="user-round"></i><strong><?= e($counts['tenants']) ?></strong><span>Tenants</span></article>
    <article class="stat-card"><i data-lucide="building-2"></i><strong><?= e($counts['properties']) ?></strong><span>Properties</span></article>
    <article class="stat-card"><i data-lucide="calendar-check"></i><strong><?= e($counts['bookings']) ?></strong><span>Bookings</span></article>
    <article class="stat-card"><i data-lucide="clock"></i><strong><?= e($counts['pending']) ?></strong><span>Pending</span></article>
    <article class="stat-card"><i data-lucide="heart"></i><strong><?= e($counts['saved']) ?></strong><span>Saved homes</span></article>
</section>

<section class="admin-control-grid">
    <a class="control-card" href="property-form.php"><i data-lucide="plus-circle"></i><strong>Add property</strong><span>Create a listing for demo or real data.</span></a>
    <a class="control-card" href="properties.php"><i data-lucide="search"></i><strong>Browse site</strong><span>Review the tenant-facing property page.</span></a>
    <a class="control-card" href="bookings.php"><i data-lucide="calendar-days"></i><strong>Booking queue</strong><span>Open the full booking management screen.</span></a>
    <a class="control-card" href="demo-tour.php"><i data-lucide="presentation"></i><strong>Demo tour</strong><span>Use the project explanation flow.</span></a>
</section>

<section class="section-heading tight"><div><h2>Latest Properties</h2></div></section>
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Property</th>
                <th>Owner</th>
                <th>City</th>
                <th>Rent</th>
                <th>Status</th>
                <th>Controls</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($properties as $property): ?>
                <tr>
                    <td><?= e($property['title']) ?></td>
                    <td><?= e($property['owner_name']) ?></td>
                    <td><?= e($property['city']) ?></td>
                    <td><?= e(money($property['price'])) ?></td>
                    <td><span class="badge badge-<?= e(badge_class($property['status'])) ?>"><?= e(ucfirst($property['status'])) ?></span></td>
                    <td class="admin-actions">
                        <form class="inline-form" method="post">
                            <input type="hidden" name="action" value="property_status">
                            <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                            <select name="status">
                                <?php foreach (['active', 'booked', 'unavailable'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $property['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="icon-button" type="submit" aria-label="Save"><i data-lucide="save"></i></button>
                        </form>
                        <a class="icon-button" href="property.php?id=<?= e($property['id']) ?>" aria-label="View property"><i data-lucide="eye"></i></a>
                        <a class="icon-button" href="property-form.php?id=<?= e($property['id']) ?>" aria-label="Edit property"><i data-lucide="pencil"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<section class="section-heading tight"><div><h2>Users</h2></div></section>
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Controls</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $account): ?>
                <tr>
                    <td><?= e($account['name']) ?></td>
                    <td><?= e($account['email']) ?></td>
                    <td><?= e($account['phone']) ?></td>
                    <td><span class="badge badge-info"><?= e(ucfirst($account['role'])) ?></span></td>
                    <td><?= e(date('d M Y', strtotime($account['created_at']))) ?></td>
                    <td class="admin-actions">
                        <form class="inline-form" method="post">
                            <input type="hidden" name="action" value="user_role">
                            <input type="hidden" name="user_id" value="<?= e($account['id']) ?>">
                            <select name="role" <?= (int) $account['id'] === (int) $user['id'] ? 'disabled' : '' ?>>
                                <?php foreach (['admin', 'owner', 'tenant'] as $role): ?>
                                    <option value="<?= e($role) ?>" <?= $account['role'] === $role ? 'selected' : '' ?>><?= e(ucfirst($role)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="icon-button" type="submit" aria-label="Update role" <?= (int) $account['id'] === (int) $user['id'] ? 'disabled' : '' ?>><i data-lucide="save"></i></button>
                        </form>
                        <form method="post" data-confirm="Delete this user and related records?">
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="user_id" value="<?= e($account['id']) ?>">
                            <button class="icon-button danger" type="submit" aria-label="Delete user" <?= (int) $account['id'] === (int) $user['id'] ? 'disabled' : '' ?>><i data-lucide="trash-2"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<section class="section-heading tight"><div><h2>Booking Controls</h2></div></section>
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Property</th>
                <th>Tenant</th>
                <th>Owner</th>
                <th>Visit</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= e($booking['title']) ?><br><span class="table-subtext"><?= e($booking['city']) ?></span></td>
                    <td><?= e($booking['tenant_name']) ?></td>
                    <td><?= e($booking['owner_name']) ?></td>
                    <td><?= e(date('d M Y', strtotime($booking['visit_date']))) ?></td>
                    <td><span class="badge badge-<?= e(badge_class($booking['status'])) ?>"><?= e(ucfirst($booking['status'])) ?></span></td>
                    <td>
                        <form class="inline-form" method="post">
                            <input type="hidden" name="action" value="booking_status">
                            <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                            <select name="status">
                                <?php foreach (['pending', 'approved', 'rejected', 'cancelled'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $booking['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="icon-button" type="submit" aria-label="Update booking"><i data-lucide="save"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>