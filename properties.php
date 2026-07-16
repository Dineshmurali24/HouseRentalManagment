<?php
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Properties';
$city = trim($_GET['city'] ?? '');
$type = trim($_GET['type'] ?? '');
$minPrice = trim($_GET['min_price'] ?? '');
$maxPrice = trim($_GET['max_price'] ?? '');
$keyword = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$viewer = current_user();
$savedIds = ($viewer && $viewer['role'] === 'tenant') ? saved_property_ids((int) $viewer['id']) : [];

$where = ["p.status = 'active'"];
$params = [];

if ($keyword !== '') {
    $where[] = '(p.title LIKE ? OR p.city LIKE ? OR p.address LIKE ? OR p.description LIKE ?)';
    $search = '%' . $keyword . '%';
    array_push($params, $search, $search, $search, $search);
}

if ($city !== '') {
    $where[] = 'p.city LIKE ?';
    $params[] = '%' . $city . '%';
}

if ($type !== '') {
    $where[] = 'p.type = ?';
    $params[] = $type;
}

if ($minPrice !== '') {
    $where[] = 'p.price >= ?';
    $params[] = $minPrice;
}

if ($maxPrice !== '') {
    $where[] = 'p.price <= ?';
    $params[] = $maxPrice;
}

$orderBy = match ($sort) {
    'rent_low' => 'p.price ASC',
    'rent_high' => 'p.price DESC',
    'largest' => 'p.area_sqft DESC',
    default => 'p.created_at DESC',
};

$sql = "SELECT p.*, u.name AS owner_name
        FROM properties p
        JOIN users u ON u.id = p.owner_id
        WHERE " . implode(' AND ', $where) . '
    ORDER BY ' . $orderBy;
$statement = db()->prepare($sql);
$statement->execute($params);
$properties = $statement->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact">
    <div>
        <span class="eyebrow">Smart search</span>
        <h1>Find your next home</h1>
    </div>
</section>

<div class="quick-filters" aria-label="Popular searches">
    <a href="properties.php?city=Bangalore">Bangalore</a>
    <a href="properties.php?type=apartment">Apartments</a>
    <a href="properties.php?max_price=15000">Under Rs. 15k</a>
    <a href="properties.php?type=villa">Villas</a>
</div>

<form class="filter-bar" method="get" action="properties.php">
    <label>Search
        <input type="search" name="q" placeholder="2 BHK, family home, near metro" value="<?= e($keyword) ?>">
    </label>
    <label>City
        <input type="text" name="city" placeholder="Bangalore" value="<?= e($city) ?>">
    </label>
    <label>Type
        <select name="type">
            <option value="">Any type</option>
            <?php foreach (['apartment', 'house', 'villa', 'studio'] as $propertyType): ?>
                <option value="<?= e($propertyType) ?>" <?= $type === $propertyType ? 'selected' : '' ?>><?= e(ucfirst($propertyType)) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Min Rent
        <input type="number" name="min_price" min="0" value="<?= e($minPrice) ?>">
    </label>
    <label>Max Rent
        <input type="number" name="max_price" min="0" value="<?= e($maxPrice) ?>">
    </label>
    <label>Sort
        <select name="sort">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="rent_low" <?= $sort === 'rent_low' ? 'selected' : '' ?>>Rent low to high</option>
            <option value="rent_high" <?= $sort === 'rent_high' ? 'selected' : '' ?>>Rent high to low</option>
            <option value="largest" <?= $sort === 'largest' ? 'selected' : '' ?>>Largest area</option>
        </select>
    </label>
    <button class="button" type="submit"><i data-lucide="sliders-horizontal"></i>Filter</button>
    <a class="button ghost" href="properties.php"><i data-lucide="rotate-ccw"></i>Reset</a>
</form>

<section class="section-heading tight">
    <div>
        <h2><?= count($properties) ?> properties found</h2>
    </div>
</section>

<?php if (!$properties): ?>
    <div class="empty-state">
        <i data-lucide="search-x"></i>
        <h2>No matching properties</h2>
        <p>Try another city, rent range, or property type.</p>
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
                    <?php if ($viewer && $viewer['role'] === 'tenant'): ?>
                        <?php $isSaved = in_array((int) $property['id'], $savedIds, true); ?>
                        <form class="save-form" method="post" action="saved-toggle.php">
                            <input type="hidden" name="property_id" value="<?= e($property['id']) ?>">
                            <input type="hidden" name="next" value="<?= e('properties.php?' . http_build_query($_GET)) ?>">
                            <button class="icon-button save-button <?= $isSaved ? 'active' : '' ?>" type="submit" aria-label="<?= $isSaved ? 'Remove saved home' : 'Save home' ?>"><i data-lucide="heart"></i></button>
                        </form>
                    <?php endif; ?>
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