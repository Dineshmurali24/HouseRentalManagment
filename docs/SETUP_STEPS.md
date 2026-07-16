# SmartRent Setup Steps

This file explains how to run the SmartRent PHP + MySQL project on any Windows machine from start to finish.

## 1. Software Required

Install one local PHP/MySQL web stack. Use either XAMPP or Laragon.

Recommended for college demo:

- XAMPP: Apache + PHP + MySQL/MariaDB + phpMyAdmin
- Laragon: Apache/PHP/MySQL stack with a simple local development environment
- Browser: Chrome, Edge, or Firefox
- Code editor: VS Code

## 2. Project Folder

Copy the full SmartRent project folder to the web server root.

If using XAMPP:

```text
C:\xampp\htdocs\basic-smart-rental-php
```

If using Laragon:

```text
C:\laragon\www\basic-smart-rental-php
```

The project must contain these important files and folders:

```text
basic-smart-rental-php/
  index.php
  login.php
  register.php
  dashboard.php
  properties.php
  property.php
  property-form.php
  admin.php
  bookings.php
  demo-tour.php
  config/database.php
  database/basic_smart_rental.sql
  assets/css/style.css
  assets/js/app.js
  uploads/properties/
```

## 3. Start Local Server

### Option A: XAMPP

1. Open XAMPP Control Panel.
2. Start `Apache`.
3. Start `MySQL`.
4. Confirm Apache and MySQL show green/running status.

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Open project:

```text
http://localhost/basic-smart-rental-php/
```

### Option B: Laragon

1. Open Laragon.
2. Click `Start All`, or start Apache/PHP and MySQL.
3. Put project folder inside `C:\laragon\www`.

Open project:

```text
http://localhost/basic-smart-rental-php/
```

If using PHP built-in server instead:

```powershell
cd C:\laragon\www\basic-smart-rental-php
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -S 127.0.0.1:8080
```

Then open:

```text
http://127.0.0.1:8080/
```

## 4. Create and Import Database

The database file is:

```text
database/basic_smart_rental.sql
```

### Import Using phpMyAdmin

1. Open phpMyAdmin.
2. Click `Import` from the top menu.
3. Choose file: `database/basic_smart_rental.sql`.
4. Click `Go`.
5. phpMyAdmin will create the database and all required tables.

Expected database name:

```text
basic_smart_rental
```

Expected tables:

```text
users
properties
bookings
saved_properties
```

### Import Using MySQL Command Line

If MySQL command line is available:

```powershell
mysql -u root < database/basic_smart_rental.sql
```

If using Laragon MySQL:

```powershell
Get-Content database/basic_smart_rental.sql | C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe -u root
```

## 5. Configure Database Connection

Open this file:

```text
config/database.php
```

Default XAMPP/Laragon local settings:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'basic_smart_rental';
const DB_USER = 'root';
const DB_PASS = '';
```

If your MySQL has a password, update `DB_PASS`:

```php
const DB_PASS = 'your_mysql_password';
```

If MySQL runs on a different port, change the DSN inside `db()` or configure MySQL to use port `3306`.

## 6. Upload Folder Permission

Property image uploads are stored here:

```text
uploads/properties/
```

Make sure this folder exists. On Windows XAMPP/Laragon, normal folder permission is usually enough.

When adding a property:

- You can upload an image from the computer.
- You can paste an image URL.
- If both are provided, the uploaded image is used.

## 7. Default Demo Login Details

Use these accounts for testing and college presentation.

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@smartrent.local | Admin@123 |
| Owner | owner@smartrent.local | Owner@123 |
| Tenant | tenant@smartrent.local | Tenant@123 |

## 8. Important Pages

| Page | Purpose |
|------|---------|
| `index.php` | Home page and featured properties |
| `properties.php` | Search, filter, sort, and save properties |
| `property.php?id=1` | Property details and booking request |
| `login.php` | Login page with demo account buttons |
| `register.php` | New tenant/owner registration |
| `dashboard.php` | Role-based dashboard |
| `saved-properties.php` | Tenant saved homes shortlist |
| `bookings.php` | Booking request management |
| `property-form.php` | Owner/admin add or edit property with image upload |
| `admin.php` | Admin controls for users, properties, and bookings |
| `demo-tour.php` | Guided presentation tour for teachers |

## 9. How to Demonstrate the Project

1. Open `demo-tour.php`.
2. Click `Start Guided Tour`.
3. Explain each tour step:
   - Home overview
   - Property search
   - Tenant workflow
   - Owner workflow
   - Admin controls
   - Technical summary
4. Use demo credentials to login as Admin, Owner, and Tenant.
5. Add one property using uploaded image.
6. Search that property as tenant.
7. Save the property.
8. Request a visit.
9. Approve/reject booking as owner or admin.

## 10. Common Problems and Solutions

### Database connection failed

Check:

- Apache/PHP server is running.
- MySQL is running.
- Database was imported.
- `config/database.php` has correct username/password.

### Page shows PHP code instead of website

Apache/PHP is not configured correctly. Use XAMPP/Laragon, or run the PHP built-in server.

### Images are not uploading

Check:

- `uploads/properties` folder exists.
- Image file is JPG, PNG, WEBP, or GIF.
- Image size is under 5 MB.

### Login not working

Re-import the SQL file and use the exact demo credentials.

### Port already in use

If port 80 is busy, use PHP server on 8080:

```powershell
php -S 127.0.0.1:8080
```

Then open:

```text
http://127.0.0.1:8080/
```

## 11. Files to Carry to Another Machine

Copy the full folder:

```text
basic-smart-rental-php
```

Do not copy only PHP files. The project needs:

- PHP pages
- CSS and JS files
- SQL database file
- uploads folder
- config folder

## 12. Final Checklist

Before presentation, confirm:

- Apache/PHP is running.
- MySQL is running.
- `basic_smart_rental` database exists.
- Home page opens.
- Demo Tour opens.
- Admin login works.
- Owner can add property.
- Tenant can save property and request booking.
- Uploaded property image displays correctly.
