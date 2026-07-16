<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['tenant']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('properties.php');
}

$propertyId = (int) ($_POST['property_id'] ?? 0);
$visitDate = $_POST['visit_date'] ?? '';
$message = trim($_POST['message'] ?? '');

$propertyStatement = db()->prepare("SELECT id, status FROM properties WHERE id = ? AND status = 'active'");
$propertyStatement->execute([$propertyId]);
$property = $propertyStatement->fetch();

if (!$property) {
    set_flash('This property is not available for booking.', 'warning');
    redirect('properties.php');
}

if ($visitDate === '' || strtotime($visitDate) < strtotime(date('Y-m-d'))) {
    set_flash('Please choose a valid visit date.', 'warning');
    redirect('property.php?id=' . $propertyId);
}

$statement = db()->prepare('INSERT INTO bookings (property_id, tenant_id, visit_date, message, status) VALUES (?, ?, ?, ?, ?)');
$statement->execute([$propertyId, $user['id'], $visitDate, $message, 'pending']);

set_flash('Booking request submitted. The owner can approve or reject it from their dashboard.');
redirect('bookings.php');