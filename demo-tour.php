<?php
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Demo Tour';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero compact dashboard-hero demo-hero">
    <div>
        <span class="eyebrow">College presentation mode</span>
        <h1>Project demo tour</h1>
        <p class="muted">Use this guided flow to explain SmartRent from public browsing to tenant bookings, owner listing control, and admin management.</p>
    </div>
    <div class="hero-actions">
        <button class="button" type="button" data-tour-start><i data-lucide="play-circle"></i>Start Guided Tour</button>
        <a class="button secondary" href="login.php"><i data-lucide="log-in"></i>Open Login</a>
    </div>
</section>

<section class="demo-credentials">
    <article>
        <i data-lucide="shield-check"></i>
        <strong>Admin</strong>
        <span>admin@smartrent.local</span>
        <code>Admin@123</code>
    </article>
    <article>
        <i data-lucide="briefcase-business"></i>
        <strong>Owner</strong>
        <span>owner@smartrent.local</span>
        <code>Owner@123</code>
    </article>
    <article>
        <i data-lucide="user-round"></i>
        <strong>Tenant</strong>
        <span>tenant@smartrent.local</span>
        <code>Tenant@123</code>
    </article>
</section>

<section class="tour-grid">
    <article class="tour-card" data-tour-step="Start with the home page. Explain the brand, active property count, featured listings, and the purpose of the system." data-tour-link="index.php">
        <span>01</span>
        <i data-lucide="home"></i>
        <h2>Home overview</h2>
        <p>Introduce SmartRent as a rental discovery and management system.</p>
        <a class="text-link" href="index.php">Open home <i data-lucide="arrow-right"></i></a>
    </article>
    <article class="tour-card" data-tour-step="Open the properties page. Demonstrate search, city filters, type filters, rent range, sorting, and saved homes." data-tour-link="properties.php">
        <span>02</span>
        <i data-lucide="search"></i>
        <h2>Property search</h2>
        <p>Show how tenants find suitable homes with filters and sorting.</p>
        <a class="text-link" href="properties.php">Open properties <i data-lucide="arrow-right"></i></a>
    </article>
    <article class="tour-card" data-tour-step="Login as tenant. Show saved homes, property details, owner contact actions, visit request form, and booking cancellation." data-tour-link="login.php">
        <span>03</span>
        <i data-lucide="heart"></i>
        <h2>Tenant workflow</h2>
        <p>Explain shortlist, booking request, and visit tracking features.</p>
        <a class="text-link" href="login.php">Login as tenant <i data-lucide="arrow-right"></i></a>
    </article>
    <article class="tour-card" data-tour-step="Login as owner. Show add property, image upload or URL option, property edit/delete, and booking approvals." data-tour-link="property-form.php">
        <span>04</span>
        <i data-lucide="building-2"></i>
        <h2>Owner workflow</h2>
        <p>Demonstrate listing creation, uploaded images, and owner dashboard controls.</p>
        <a class="text-link" href="property-form.php">Open add property <i data-lucide="arrow-right"></i></a>
    </article>
    <article class="tour-card" data-tour-step="Login as admin. Show user role management, property status updates, booking controls, system counts, and quick admin actions." data-tour-link="admin.php">
        <span>05</span>
        <i data-lucide="settings"></i>
        <h2>Admin controls</h2>
        <p>Show full control over users, properties, bookings, and system monitoring.</p>
        <a class="text-link" href="admin.php">Open admin <i data-lucide="arrow-right"></i></a>
    </article>
    <article class="tour-card" data-tour-step="Close by explaining the database tables: users, properties, bookings, and saved_properties. Mention PHP sessions, role checks, and MySQL storage." data-tour-link="dashboard.php">
        <span>06</span>
        <i data-lucide="database"></i>
        <h2>Technical summary</h2>
        <p>Explain PHP, MySQL, sessions, roles, image upload, and CRUD operations.</p>
        <a class="text-link" href="dashboard.php">Open dashboard <i data-lucide="arrow-right"></i></a>
    </article>
</section>

<section class="presentation-script">
    <h2>Short explanation script</h2>
    <p>SmartRent solves the rental workflow by connecting tenants, owners, and admins. Tenants can search homes, save options, contact owners, and request visits. Owners can add listings with uploaded images, manage their properties, and respond to bookings. Admins can control users, property status, and booking status from one dashboard.</p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>