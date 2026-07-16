<?php
require_once __DIR__ . '/config/helpers.php';

$user = require_role(['owner', 'admin']);
$pageTitle = 'Property Form';
$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$property = [
    'title' => '',
    'city' => '',
    'address' => '',
    'price' => '',
    'bedrooms' => 1,
    'bathrooms' => 1,
    'area_sqft' => '',
    'type' => 'apartment',
    'image_url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=900&q=80',
    'description' => '',
    'status' => 'active',
];

if ($id > 0) {
    $statement = db()->prepare('SELECT * FROM properties WHERE id = ?');
    $statement->execute([$id]);
    $property = $statement->fetch();

    if (!$property || ($user['role'] !== 'admin' && (int) $property['owner_id'] !== (int) $user['id'])) {
        set_flash('Property not found or access denied.', 'danger');
        redirect('dashboard.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadedImagePath = null;
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'price' => trim($_POST['price'] ?? ''),
        'bedrooms' => (int) ($_POST['bedrooms'] ?? 1),
        'bathrooms' => (int) ($_POST['bathrooms'] ?? 1),
        'area_sqft' => trim($_POST['area_sqft'] ?? ''),
        'type' => $_POST['type'] ?? 'apartment',
        'image_url' => trim($_POST['image_url'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
    ];

    if ($data['title'] === '' || $data['city'] === '' || $data['address'] === '' || $data['price'] === '') {
        $errors[] = 'Title, city, address and rent are required.';
    }

    if (!in_array($data['type'], ['apartment', 'house', 'villa', 'studio'], true)) {
        $errors[] = 'Choose a valid property type.';
    }

    if (!in_array($data['status'], ['active', 'booked', 'unavailable'], true)) {
        $errors[] = 'Choose a valid status.';
    }

    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed. Please try again.';
        } elseif ($_FILES['image_file']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Uploaded image must be 5 MB or smaller.';
        } else {
            $imageInfo = getimagesize($_FILES['image_file']['tmp_name']);
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];

            if (!$imageInfo || !isset($allowedTypes[$imageInfo['mime']])) {
                $errors[] = 'Upload a valid JPG, PNG, WEBP, or GIF image.';
            } else {
                $uploadDir = __DIR__ . '/uploads/properties';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileName = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$imageInfo['mime']];
                $targetPath = $uploadDir . '/' . $fileName;

                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                    $uploadedImagePath = 'uploads/properties/' . $fileName;
                } else {
                    $errors[] = 'Could not save uploaded image.';
                }
            }
        }
    }

    if ($uploadedImagePath) {
        $data['image_url'] = $uploadedImagePath;
    }

    if (!$errors) {
        if ($id > 0) {
            $statement = db()->prepare(
                'UPDATE properties
                 SET title = ?, city = ?, address = ?, price = ?, bedrooms = ?, bathrooms = ?, area_sqft = ?, type = ?, image_url = ?, description = ?, status = ?
                 WHERE id = ?'
            );
            $statement->execute([
                $data['title'], $data['city'], $data['address'], $data['price'], $data['bedrooms'], $data['bathrooms'],
                $data['area_sqft'], $data['type'], $data['image_url'], $data['description'], $data['status'], $id,
            ]);
            set_flash('Property updated successfully.');
        } else {
            $statement = db()->prepare(
                'INSERT INTO properties (owner_id, title, city, address, price, bedrooms, bathrooms, area_sqft, type, image_url, description, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $user['id'], $data['title'], $data['city'], $data['address'], $data['price'], $data['bedrooms'], $data['bathrooms'],
                $data['area_sqft'], $data['type'], $data['image_url'], $data['description'], $data['status'],
            ]);
            set_flash('Property added successfully.');
        }

        redirect('dashboard.php');
    }

    $property = array_merge($property, $data);
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact">
    <div>
        <span class="eyebrow">Owner tools</span>
        <h1><?= $id > 0 ? 'Edit Property' : 'Add Property' ?></h1>
    </div>
</section>

<form class="form-card wide" method="post" enctype="multipart/form-data">
    <?php foreach ($errors as $error): ?>
        <div class="form-alert"><?= e($error) ?></div>
    <?php endforeach; ?>

    <div class="form-grid">
        <label>Title
            <input type="text" name="title" required value="<?= e($property['title']) ?>">
        </label>
        <label>City
            <input type="text" name="city" required value="<?= e($property['city']) ?>">
        </label>
        <label>Address
            <input type="text" name="address" required value="<?= e($property['address']) ?>">
        </label>
        <label>Monthly Rent
            <input type="number" name="price" min="0" required value="<?= e($property['price']) ?>">
        </label>
        <label>Bedrooms
            <input type="number" name="bedrooms" min="0" value="<?= e($property['bedrooms']) ?>">
        </label>
        <label>Bathrooms
            <input type="number" name="bathrooms" min="0" value="<?= e($property['bathrooms']) ?>">
        </label>
        <label>Area Sqft
            <input type="number" name="area_sqft" min="0" value="<?= e($property['area_sqft']) ?>">
        </label>
        <label>Type
            <select name="type">
                <?php foreach (['apartment', 'house', 'villa', 'studio'] as $type): ?>
                    <option value="<?= e($type) ?>" <?= $property['type'] === $type ? 'selected' : '' ?>><?= e(ucfirst($type)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status">
                <?php foreach (['active', 'booked', 'unavailable'] as $status): ?>
                    <option value="<?= e($status) ?>" <?= $property['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="full-field image-options">
            <label>Upload Property Image
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif">
            </label>
            <label>Or Use Image URL
                <input type="url" name="image_url" value="<?= e($property['image_url']) ?>" placeholder="https://example.com/home.jpg">
            </label>
            <div class="image-preview-box">
                <img src="<?= e(property_image($property['image_url'])) ?>" alt="Property image preview">
                <span>Uploaded image will replace the URL when both are provided.</span>
            </div>
        </div>
        <label class="full-field">Description
            <textarea name="description" rows="6"><?= e($property['description']) ?></textarea>
        </label>
    </div>
    <div class="form-actions">
        <button class="button" type="submit"><i data-lucide="save"></i>Save Property</button>
        <a class="button ghost" href="dashboard.php">Cancel</a>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>