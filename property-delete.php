<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['owner', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$id = (int) ($_POST['id'] ?? 0);
$statement = db()->prepare('SELECT owner_id FROM properties WHERE id = ?');
$statement->execute([$id]);
$property = $statement->fetch();

if (!$property || ($user['role'] !== 'admin' && (int) $property['owner_id'] !== (int) $user['id'])) {
    set_flash('Property not found or access denied.', 'danger');
    redirect('dashboard.php');
}

$delete = db()->prepare('DELETE FROM properties WHERE id = ?');
$delete->execute([$id]);
set_flash('Property deleted successfully.');
redirect('dashboard.php');