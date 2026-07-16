<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['tenant']);
$pageTitle = 'Saved Homes';

$statement = db()->prepare(
    "SELECT p.*, u.name AS owner_name
     FROM saved_properties sp
     JOIN properties p ON p.id = sp.property_id
     JOIN users u ON u.id = p.owner_id
     WHERE sp.user_id = ?
     ORDER BY sp.created_at DESC"
);
$statement->execute([$user['id']]);
$properties = $statement->fetchAll();
$savedIds = saved_property_ids((int) $user['id']);

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact dashboard-hero">
    <div>
        <span class="eyebrow">Shortlist</span>
        <h1>Saved homes</h1>
    </div>
    <div class="hero-actions">
        <a class="button" href="properties.php"><i data-lucide="search"></i>Browse More</a>
    </div>
</section>

<?php if (!$properties): ?>
    <div class="empty-state">
        <i data-lucide="heart"></i>
        <h2>No saved homes yet</h2>
        <p>Save homes while browsing to compare your best options later.</p>
        <a class="button" href="properties.php"><i data-lucide="building-2"></i>Explore Properties</a>
    </div>
<?php else: ?>
    <section class="property-grid">
        <?php foreach ($properties as $property): ?>
            <article class="property-card">
                <div class="property-media">
                    <a href="property.php?id=<?= e($property['id']) ?>" class="property-image">
                        <img src="<?= e(property_image($property['image_url'])) ?>" alt="<?= e($property['title']) ?>">
                        <span class="badge badge-<?= e(badge_class($property['status'])) ?>"><?= e(ucfirst($property['status'])) ?></span>
                    </a>
                    <form class="save-form" method="post" action="saved-toggle.php">
                        <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                        <input type="hidden" name="next" value="saved-properties.php">
                        <button class="icon-button save-button active" type="submit" aria-label="Remove saved home"><i data-lucide="heart"></i></button>
                    </form>
                </div>
                <div class="property-body">
                    <div>
                        <h3><?= e($property['title']) ?></h3>
                        <p><i data-lucide="map-pin"></i><?= e($property['address']) ?></p>
                    </div>
                    <strong><?= e(money($property['price'])) ?><small>/month</small></strong>
                    <div class="meta-row">
                        <span><i data-lucide="bed-double"></i><?= e($property['bedrooms']) ?> Beds</span>
                        <span><i data-lucide="bath"></i><?= e($property['bathrooms']) ?> Baths</span>
                        <span><i data-lucide="ruler"></i><?= e($property['area_sqft']) ?> sqft</span>
                    </div>
                    <a class="button full secondary" href="property.php?id=<?= e($property['id']) ?>">View Details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>