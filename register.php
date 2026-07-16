<?php
require_once __DIR__ . '/config/helpers.php';

if (current_user()) {
    redirect('dashboard.php');
}

$pageTitle = 'Register';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'tenant';
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'Name, email and password are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!in_array($role, ['owner', 'tenant'], true)) {
        $errors[] = 'Choose a valid account type.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (!$errors) {
        $exists = db()->prepare('SELECT id FROM users WHERE email = ?');
        $exists->execute([$email]);

        if ($exists->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $statement = db()->prepare('INSERT INTO users (name, email, phone, role, password) VALUES (?, ?, ?, ?, ?)');
            $statement->execute([$name, $email, $phone, $role, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = db()->lastInsertId();
            set_flash('Account created successfully.');
            redirect('dashboard.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="auth-layout reverse">
    <form class="form-card" method="post" action="register.php">
        <h2>Create Account</h2>
        <?php foreach ($errors as $error): ?>
            <div class="form-alert"><?= e($error) ?></div>
        <?php endforeach; ?>
        <label>Full Name
            <input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
        </label>
        <label>Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </label>
        <label>Phone
            <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>">
        </label>
        <label>Account Type
            <select name="role" required>
                <option value="tenant" <?= (($_POST['role'] ?? '') === 'tenant') ? 'selected' : '' ?>>Tenant</option>
                <option value="owner" <?= (($_POST['role'] ?? '') === 'owner') ? 'selected' : '' ?>>Owner</option>
            </select>
        </label>
        <label>Password
            <input type="password" name="password" minlength="6" required>
        </label>
        <button class="button full" type="submit"><i data-lucide="user-plus"></i>Register</button>
        <p class="form-note">Already registered? <a href="login.php">Login</a></p>
    </form>
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=900&q=80" alt="Modern furnished apartment">
        <div>
            <span class="eyebrow">Get started</span>
            <h1>Owners list homes. Tenants request visits.</h1>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>