<?php
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Home';

$featuredStatement = db()->query(
    "SELECT p.*, u.name AS owner_name
     FROM properties p
     JOIN users u ON u.id = p.owner_id
     WHERE p.status = 'active'
     ORDER BY p.created_at DESC
     LIMIT 6"
);
$featuredProperties = $featuredStatement->fetchAll();
$viewer = current_user();
$savedIds = ($viewer && $viewer['role'] === 'tenant') ? saved_property_ids((int) $viewer['id']) : [];

$stats = [
    'properties' => db()->query("SELECT COUNT(*) FROM properties WHERE status = 'active'")->fetchColumn(),
    'owners' => db()->query("SELECT COUNT(*) FROM users WHERE role = 'owner'")->fetchColumn(),
    'bookings' => db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
];

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Rental management workspace</span>
        <h1>Rent smarter with searchable homes, saved shortlists, and fast visit requests.</h1>
        <p>SmartRent brings tenants, owners, and admins into one clean experience for discovering homes, managing listings, and tracking bookings.</p>
        <div class="hero-actions">
            <a class="button" href="properties.php"><i data-lucide="search"></i>Explore Properties</a>
            <?php if ($viewer && $viewer['role'] === 'tenant'): ?>
                <a class="button secondary" href="saved-properties.php"><i data-lucide="heart"></i>Saved Homes</a>
            <?php else: ?>
                <a class="button secondary" href="register.php"><i data-lucide="key-round"></i>Create Account</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-panel">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80" alt="Modern rental house exterior">
        <div class="hero-card">
            <span>Featured rent</span>
            <strong>Rs. 18,000/mo</strong>
            <small>2 BHK near city center</small>
        </div>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <i data-lucide="building-2"></i>
        <strong><?= e($stats['properties']) ?></strong>
        <span>Active homes</span>
    </article>
    <article class="stat-card">
        <i data-lucide="users"></i>
        <strong><?= e($stats['owners']) ?></strong>
        <span>Verified owners</span>
    </article>
    <article class="stat-card">
        <i data-lucide="calendar-check"></i>
        <strong><?= e($stats['bookings']) ?></strong>
        <span>Booking requests</span>
    </article>
</section>

<section class="section-heading">
    <div>
        <span class="eyebrow">Latest homes</span>
        <h2>Ready-to-rent properties</h2>
    </div>
    <a class="text-link" href="properties.php">View all <i data-lucide="arrow-right"></i></a>
</section>

<section class="property-grid">
    <?php foreach ($featuredProperties as $property): ?>
        <article class="property-card">
            <div class="property-media">
                <a href="property.php?id=<?= e($property['id']) ?>" class="property-image">
                    <img src="<?= e(property_image($property['image_url'])) ?>" alt="<?= e($property['title']) ?>">
                    <span class="badge badge-<?= e(badge_class($property['status'])) ?>"><?= e(ucfirst($property['status'])) ?></span>
                </a>
                <?php if ($viewer && $viewer['role'] === 'tenant'): ?>
                    <?php $isSaved = in_array((int) $property['id'], $savedIds, true); ?>
                    <form class="save-form" method="post" action="saved-toggle.php">
                        <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                        <input type="hidden" name="next" value="index.php">
                        <button class="icon-button save-button <?= $isSaved ? 'active' : '' ?>" type="submit" aria-label="<?= $isSaved ? 'Remove saved home' : 'Save home' ?>"><i data-lucide="heart"></i></button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="property-body">
                <div>
                    <h3><?= e($property['title']) ?></h3>
                    <p><i data-lucide="map-pin"></i><?= e($property['city']) ?></p>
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

<section class="feature-strip">
    <article><i data-lucide="heart"></i><strong>Save homes</strong><span>Build a personal shortlist as you browse.</span></article>
    <article><i data-lucide="calendar-days"></i><strong>Request visits</strong><span>Send visit dates directly to owners.</span></article>
    <article><i data-lucide="layout-dashboard"></i><strong>Role dashboards</strong><span>Focused tools for tenants, owners, and admins.</span></article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>