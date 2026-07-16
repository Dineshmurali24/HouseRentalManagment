<?php
require_once __DIR__ . '/config/helpers.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = db()->prepare(
    'SELECT p.*, u.name AS owner_name, u.email AS owner_email, u.phone AS owner_phone
     FROM properties p
     JOIN users u ON u.id = p.owner_id
     WHERE p.id = ?'
);
$statement->execute([$id]);
$property = $statement->fetch();

if (!$property) {
    http_response_code(404);
    $pageTitle = 'Property Not Found';
    include __DIR__ . '/includes/header.php';
    echo '<div class="empty-state"><h1>Property not found</h1><p>The property may have been removed.</p><a class="button" href="properties.php">Browse properties</a></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $property['title'];
$user = current_user();
$isSaved = $user && $user['role'] === 'tenant' ? is_saved_property((int) $user['id'], (int) $property['id']) : false;
include __DIR__ . '/includes/header.php';
?>

<section class="detail-layout">
    <article class="detail-main">
        <div class="detail-image">
            <img src="<?= e(property_image($property['image_url'])) ?>" alt="<?= e($property['title']) ?>">
            <span class="badge badge-<?= e(badge_class($property['status'])) ?>"><?= e(ucfirst($property['status'])) ?></span>
        </div>
        <div class="detail-content">
            <span class="eyebrow"><?= e(ucfirst($property['type'])) ?> in <?= e($property['city']) ?></span>
            <h1><?= e($property['title']) ?></h1>
            <p class="muted"><i data-lucide="map-pin"></i><?= e($property['address']) ?></p>
            <div class="detail-price"><?= e(money($property['price'])) ?><small>/month</small></div>
            <div class="meta-row large">
                <span><i data-lucide="bed-double"></i><?= e($property['bedrooms']) ?> Bedrooms</span>
                <span><i data-lucide="bath"></i><?= e($property['bathrooms']) ?> Bathrooms</span>
                <span><i data-lucide="ruler"></i><?= e($property['area_sqft']) ?> sqft</span>
            </div>
            <h2>About this home</h2>
            <p><?= nl2br(e($property['description'])) ?></p>
        </div>
    </article>

    <aside class="side-panel">
        <h2>Owner</h2>
        <div class="owner-box">
            <div class="avatar"><?= e(substr($property['owner_name'], 0, 1)) ?></div>
            <div>
                <strong><?= e($property['owner_name']) ?></strong>
                <span><?= e($property['owner_phone'] ?: 'Phone not added') ?></span>
                <span><?= e($property['owner_email']) ?></span>
            </div>
        </div>

        <div class="contact-actions">
            <?php if ($property['owner_phone']): ?>
                <a class="button ghost full" href="tel:<?= e($property['owner_phone']) ?>"><i data-lucide="phone"></i>Call Owner</a>
            <?php endif; ?>
            <a class="button ghost full" href="mailto:<?= e($property['owner_email']) ?>?subject=Rental enquiry for <?= rawurlencode($property['title']) ?>"><i data-lucide="mail"></i>Email Owner</a>
        </div>

        <?php if ($user && $user['role'] === 'tenant' && $property['status'] === 'active'): ?>
            <form method="post" action="saved-toggle.php">
                <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                <input type="hidden" name="next" value="property.php?id=<?= e($property['id']) ?>">
                <button class="button full <?= $isSaved ? 'secondary' : 'ghost' ?>" type="submit"><i data-lucide="heart"></i><?= $isSaved ? 'Saved Home' : 'Save Home' ?></button>
            </form>
            <form class="booking-form" method="post" action="booking-create.php">
                <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                <label>Visit Date
                    <input type="date" name="visit_date" required min="<?= e(date('Y-m-d')) ?>">
                </label>
                <label>Message
                    <textarea name="message" rows="4" placeholder="I want to visit this property."></textarea>
                </label>
                <button class="button full" type="submit"><i data-lucide="calendar-plus"></i>Request Visit</button>
            </form>
        <?php elseif (!$user): ?>
            <a class="button full" href="login.php"><i data-lucide="log-in"></i>Login to Book</a>
        <?php elseif ($user['role'] === 'owner' && (int) $property['owner_id'] === (int) $user['id']): ?>
            <a class="button full" href="property-form.php?id=<?= e($property['id']) ?>"><i data-lucide="pencil"></i>Edit Property</a>
        <?php else: ?>
            <div class="form-note">Booking is available for tenant accounts only.</div>
        <?php endif; ?>
    </aside>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>