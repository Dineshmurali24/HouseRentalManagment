<?php
require_once __DIR__ . '/config/helpers.php';

if (current_user()) {
    redirect('dashboard.php');
}

$pageTitle = 'Login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $statement = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$email]);
        $account = $statement->fetch();

        if ($account && verify_demo_password($password, $account['password'])) {
            $_SESSION['user_id'] = $account['id'];
            set_flash('Welcome back, ' . $account['name'] . '.');
            redirect('dashboard.php');
        }

        $errors[] = 'Invalid email or password.';
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="auth-layout">
    <div class="auth-visual">
        <img src="https://images.unsplash.com/photo-1560184897-ae75f418493e?auto=format&fit=crop&w=900&q=80" alt="Bright apartment living room">
        <div>
            <span class="eyebrow">Welcome back</span>
            <h1>Manage your rentals with clarity.</h1>
        </div>
    </div>
    <form class="form-card" method="post" action="login.php">
        <h2>Login</h2>
        <?php foreach ($errors as $error): ?>
            <div class="form-alert"><?= e($error) ?></div>
        <?php endforeach; ?>
        <label>Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button class="button full" type="submit"><i data-lucide="log-in"></i>Login</button>
        <div class="demo-logins">
            <button type="button" class="chip" data-demo-login="admin@smartrent.local|Admin@123">Admin</button>
            <button type="button" class="chip" data-demo-login="owner@smartrent.local|Owner@123">Owner</button>
            <button type="button" class="chip" data-demo-login="tenant@smartrent.local|Tenant@123">Tenant</button>
        </div>
        <p class="form-note">New here? <a href="register.php">Create an account</a></p>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>