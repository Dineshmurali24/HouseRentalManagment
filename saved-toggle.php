<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['tenant']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('properties.php');
}

$propertyId = (int) ($_POST['property_id'] ?? 0);
$next = safe_next_url($_POST['next'] ?? 'properties.php');

$propertyStatement = db()->prepare('SELECT id FROM properties WHERE id = ?');
$propertyStatement->execute([$propertyId]);

if (!$propertyStatement->fetch()) {
    set_flash('Property not found.', 'warning');
    redirect($next);
}

if (is_saved_property((int) $user['id'], $propertyId)) {
    $statement = db()->prepare('DELETE FROM saved_properties WHERE user_id = ? AND property_id = ?');
    $statement->execute([$user['id'], $propertyId]);
    set_flash('Removed from saved homes.');
} else {
    $statement = db()->prepare('INSERT IGNORE INTO saved_properties (user_id, property_id) VALUES (?, ?)');
    $statement->execute([$user['id'], $propertyId]);
    set_flash('Saved to your shortlist.');
}

redirect($next);