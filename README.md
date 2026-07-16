# SmartRent

A fully working house rental management project built with HTML, CSS, JavaScript, PHP, MySQL, and phpMyAdmin.

## Features

- Public home page with featured rental properties
- Search and filter by keyword, city, property type, and rent range
- Sort properties by newest, rent, or area
- Save homes to a personal tenant shortlist
- Tenant registration, login, and visit booking requests
- Tenant booking cancellation
- Add properties with either uploaded images or image URLs
- Owner dashboard with add, edit, delete, and view property tools
- Owner booking approval and rejection
- Admin dashboard with user roles, user deletion, property controls, booking controls, and system stats
- Demo Tour page for easy college presentation walkthroughs
- Responsive polished UI with dark mode and mobile navigation

## Default Login Details

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@smartrent.local | Admin@123 |
| Owner | owner@smartrent.local | Owner@123 |
| Tenant | tenant@smartrent.local | Tenant@123 |

## Setup With XAMPP and phpMyAdmin

1. Copy the `basic-smart-rental-php` folder into your XAMPP `htdocs` folder.
   Example: `C:\xampp\htdocs\basic-smart-rental-php`

2. Start Apache and MySQL from the XAMPP control panel.

3. Open phpMyAdmin: `http://localhost/phpmyadmin`

4. Import this file:
   `database/basic_smart_rental.sql`

5. Check database credentials in `config/database.php`.
   Default XAMPP settings are already configured:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'basic_smart_rental';
const DB_USER = 'root';
const DB_PASS = '';
```

6. Open the project in your browser:
   `http://localhost/basic-smart-rental-php/`

## Main Pages

- `index.php` - Home page
- `properties.php` - Browse and filter properties
- `property.php?id=1` - Property details
- `login.php` - Login page
- `register.php` - Registration page
- `dashboard.php` - Role-based dashboard
- `bookings.php` - Booking management
- `admin.php` - Admin dashboard

## Notes

- This project intentionally uses clear PHP pages so the code remains easy to study and extend.
- Demo user passwords use seeded SHA-256 hashes so the SQL file can be imported directly. Newly registered users use PHP `password_hash`.
- Property images use public image URLs, so an internet connection is needed to display them.