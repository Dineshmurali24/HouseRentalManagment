# SmartRent Project PPT Documentation

Use this file to create a complete PowerPoint presentation for the SmartRent project. Each section below can be used as one slide or split into multiple slides depending on the required presentation length.

## Suggested PPT Title

SmartRent: House Rental Management System Using PHP and MySQL

## Slide 1: Title Slide

Title:
SmartRent

Subtitle:
House Rental Management System Using PHP, MySQL, HTML, CSS, and JavaScript

Presented by:
Your Name

Department / College:
Your Department and College Name

Guide / Faculty:
Faculty Name

Speaker Notes:
This project is a web-based rental management system that connects tenants, property owners, and admins in one platform.

## Slide 2: Introduction

Content:

- SmartRent is a web application for managing rental properties.
- It helps tenants search homes, save properties, and request visits.
- It helps owners add and manage property listings.
- It helps admins control users, properties, and bookings.

Speaker Notes:
The rental process usually involves manual communication, scattered property details, and poor tracking. SmartRent provides one central place to manage the process.

## Slide 3: Problem Statement

Content:

- Tenants find it difficult to search verified rental properties.
- Owners need a simple platform to publish and manage properties.
- Booking requests are hard to track manually.
- Admins need control over users, listings, and booking status.
- Property images and details should be easy to update.

Speaker Notes:
The aim of this project is to reduce manual work and create a simple digital platform for rental discovery and management.

## Slide 4: Project Objectives

Content:

- Build a user-friendly rental property platform.
- Provide role-based dashboards for Admin, Owner, and Tenant.
- Allow property search, filters, and sorting.
- Allow tenants to save homes and request visits.
- Allow owners to add listings with uploaded images or image URLs.
- Allow admins to manage users, properties, and bookings.
- Provide a demo tour for easy project explanation.

Speaker Notes:
The project focuses on usability, clear workflows, and practical CRUD operations using PHP and MySQL.

## Slide 5: Technology Stack

Content:

| Layer | Technology |
|------|------------|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP or Laragon |
| Database Tool | phpMyAdmin |
| Icons | Lucide Icons |
| Styling | Custom responsive CSS |

Speaker Notes:
This stack is suitable for college projects because it is easy to install, easy to understand, and widely used for web development basics.

## Slide 6: System Modules

Content:

- Public module
- Authentication module
- Tenant module
- Owner module
- Admin module
- Property module
- Booking module
- Saved homes module
- Demo tour module

Speaker Notes:
The system is divided into modules so that every role has separate responsibilities and controls.

## Slide 7: User Roles

Content:

Admin:

- Manage users
- Update user roles
- Delete users
- Control properties
- Control bookings
- View system stats

Owner:

- Add property
- Upload image or use image URL
- Edit/delete own properties
- Approve/reject booking requests

Tenant:

- Search properties
- Save properties
- View property details
- Request visits
- Cancel bookings

Speaker Notes:
Role-based access makes sure each user only sees and performs allowed actions.

## Slide 8: Main Features

Content:

- Responsive home page
- Property search and filtering
- Sorting by rent, newest, and area
- Property detail page
- Tenant saved homes shortlist
- Visit booking request
- Booking cancellation
- Owner property CRUD
- Image upload and image URL support
- Admin controls
- Guided demo tour
- Dark mode and modern UI

Speaker Notes:
These features make the system usable for real rental workflows and also easy to demonstrate.

## Slide 9: Architecture Diagram

Content:

Use this diagram in PPT:

```text
User Browser
   |
   | HTML / CSS / JavaScript
   v
PHP Pages and Controllers
   |
   | PDO Database Queries
   v
MySQL Database
   |
   v
Tables: users, properties, bookings, saved_properties
```

Speaker Notes:
The browser sends requests to PHP pages. PHP handles sessions, validation, and database operations using PDO. MySQL stores the application data.

## Slide 10: Project Folder Structure

Content:

```text
basic-smart-rental-php/
  assets/
    css/style.css
    js/app.js
  config/
    database.php
    helpers.php
  database/
    basic_smart_rental.sql
  docs/
    SETUP_STEPS.md
    PPT_DOCUMENTATION.md
  includes/
    header.php
    footer.php
  uploads/properties/
  index.php
  properties.php
  property.php
  property-form.php
  dashboard.php
  bookings.php
  admin.php
  demo-tour.php
```

Speaker Notes:
The project uses a simple PHP file structure. Shared code is placed in config and includes folders.

## Slide 11: Database Design

Content:

Tables:

- users
- properties
- bookings
- saved_properties

Relationships:

- One owner can have many properties.
- One tenant can create many bookings.
- One property can have many bookings.
- One tenant can save many properties.

Speaker Notes:
The database uses foreign keys to connect users, properties, bookings, and saved homes.

## Slide 12: Users Table

Content:

Important fields:

- id
- name
- email
- phone
- role
- password
- created_at

Purpose:
Stores Admin, Owner, and Tenant accounts.

Speaker Notes:
The role field controls access to dashboards and actions.

## Slide 13: Properties Table

Content:

Important fields:

- id
- owner_id
- title
- city
- address
- price
- bedrooms
- bathrooms
- area_sqft
- type
- image_url
- description
- status

Purpose:
Stores all property listings.

Speaker Notes:
The image_url field stores either an external image URL or the uploaded image path.

## Slide 14: Bookings Table

Content:

Important fields:

- id
- property_id
- tenant_id
- visit_date
- message
- status
- created_at

Booking statuses:

- pending
- approved
- rejected
- cancelled

Speaker Notes:
This table tracks visit requests from tenants to property owners.

## Slide 15: Saved Properties Table

Content:

Important fields:

- id
- user_id
- property_id
- created_at

Purpose:
Allows tenants to save properties in a shortlist.

Speaker Notes:
A unique rule prevents the same tenant from saving the same property multiple times.

## Slide 16: Working Principle

Content:

1. User opens SmartRent in browser.
2. PHP starts session and checks login status.
3. User chooses action like search, save, book, add property, or admin update.
4. PHP validates request and user role.
5. PHP performs database operation using PDO.
6. Updated result is displayed in the browser.

Speaker Notes:
The system works using request-response flow. PHP connects frontend actions with database operations.

## Slide 17: Authentication Flow

Content:

1. User enters email and password.
2. PHP checks user record in MySQL.
3. Password is verified.
4. User ID is stored in PHP session.
5. Dashboard is displayed according to role.

Speaker Notes:
Sessions keep users logged in while they use the site.

## Slide 18: Tenant Workflow

Content:

Tenant can:

- Register or login
- Browse properties
- Filter and sort listings
- Save properties
- View property details
- Contact owner
- Request visit date
- Cancel booking request

Speaker Notes:
This workflow is useful for students, families, and working professionals searching for rental homes.

## Slide 19: Owner Workflow

Content:

Owner can:

- Login to dashboard
- Add property
- Upload property image
- Use image URL as alternative
- Edit property
- Delete property
- View booking requests
- Approve or reject bookings

Speaker Notes:
The image upload option makes the project more practical because owners can add real property photos.

## Slide 20: Admin Workflow

Content:

Admin can:

- View total users, owners, tenants, properties, bookings, pending requests, and saved homes
- Change user roles
- Delete users
- Update property status
- View and edit properties
- Update booking status
- Open demo tour and main system pages quickly

Speaker Notes:
The admin panel provides system-wide control, which is important for managing platform quality.

## Slide 21: Image Upload Feature

Content:

- Add Property page provides two image options.
- Option 1: Upload image from computer.
- Option 2: Paste image URL.
- Uploaded image is stored in `uploads/properties`.
- If both upload and URL are provided, uploaded image is displayed.

Speaker Notes:
This feature improves usability because the owner does not need to depend only on internet image links.

## Slide 22: Demo Tour Feature

Content:

- A Demo Tour button is available in the navigation.
- It opens a guided presentation page.
- Tour has 6 explanation steps.
- It includes demo credentials.
- It includes a short explanation script.

Speaker Notes:
This feature is specially designed for college project presentation so the student can explain the system confidently.

## Slide 23: User Interface Design

Content:

- Modern responsive layout
- Clean navigation bar
- Property cards with images
- Save buttons with heart icon
- Role-based dashboards
- Admin control cards
- Dark mode support
- Mobile-friendly layout

Speaker Notes:
The UI is designed to be simple, modern, and easy to demonstrate on projector screens.

## Slide 24: Security and Validation

Content:

- Role-based access checks
- Session-based login
- Prepared statements with PDO
- Password hashing for registered users
- Input validation for forms
- Image type validation
- Image size limit of 5 MB

Speaker Notes:
The project uses basic security practices suitable for an academic PHP application.

## Slide 25: CRUD Operations

Content:

Create:

- Register user
- Add property
- Create booking
- Save property

Read:

- View properties
- View dashboard
- View bookings

Update:

- Edit property
- Update booking status
- Update user role

Delete:

- Delete property
- Delete user
- Remove saved property

Speaker Notes:
The project demonstrates complete CRUD operations across multiple modules.

## Slide 26: Screens to Show in Live Demo

Content:

1. Home page
2. Properties search page
3. Property detail page
4. Login page
5. Tenant dashboard
6. Saved homes page
7. Booking page
8. Owner add property page
9. Admin dashboard
10. Demo tour page

Speaker Notes:
Use the Demo Tour page as the main presentation controller.

## Slide 27: Demo Credentials

Content:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@smartrent.local | Admin@123 |
| Owner | owner@smartrent.local | Owner@123 |
| Tenant | tenant@smartrent.local | Tenant@123 |

Speaker Notes:
These accounts are preloaded in the database for easy testing and presentation.

## Slide 28: Advantages

Content:

- Simple to install and run locally
- Easy for students to understand
- Covers real-world rental workflow
- Uses practical database relationships
- Includes role-based dashboards
- Includes modern UI and guided tour
- Supports image upload
- Demonstrates complete CRUD operations

Speaker Notes:
The project is suitable for final-year or mini-project demonstration because it combines frontend, backend, database, and user roles.

## Slide 29: Limitations

Content:

- Runs as a local PHP/MySQL project
- No online payment integration
- No email/SMS notification integration
- No advanced map-based search
- No production-level deployment security

Speaker Notes:
These limitations can be improved in future versions.

## Slide 30: Future Enhancements

Content:

- Online rent payment module
- Email/SMS notifications
- Google Maps integration
- Advanced property recommendation
- Review and rating system
- PDF rental agreement generation
- Cloud deployment
- Multi-image gallery for each property

Speaker Notes:
Future enhancements can make the system closer to a commercial rental platform.

## Slide 31: Conclusion

Content:

- SmartRent provides a complete rental management workflow.
- It supports tenants, owners, and admins.
- It includes property search, saved homes, booking requests, image upload, admin controls, and demo tour.
- It is built with PHP, MySQL, HTML, CSS, and JavaScript.
- It demonstrates practical web development and database management concepts.

Speaker Notes:
The project successfully solves the basic rental management problem using a simple and understandable web technology stack.

## Slide 32: Thank You

Content:

Thank You

Questions?

Speaker Notes:
End the presentation and invite questions from teachers or evaluators.

## Recommended PPT Design

Use this visual style:

- Theme colors: blue, white, charcoal, orange accent
- Font: Calibri, Aptos, Inter, or Segoe UI
- Use screenshots of the actual SmartRent pages
- Keep each slide clean with 4 to 6 bullet points
- Use icons for Admin, Owner, Tenant, Home, Database, Booking
- Add one architecture diagram and one database relationship diagram

## Screenshots to Capture

Capture these screens from the running project:

- Home page
- Properties page with filters
- Property detail page
- Add Property page with upload option
- Tenant saved homes page
- Booking management page
- Admin dashboard
- Demo Tour page

## Live Demo Order

Use this sequence during presentation:

1. Open `demo-tour.php`.
2. Click `Start Guided Tour`.
3. Show home page.
4. Show property search and sorting.
5. Login as tenant.
6. Save a property.
7. Request a visit.
8. Login as owner.
9. Add property with uploaded image.
10. Approve/reject booking.
11. Login as admin.
12. Show user, property, and booking controls.
13. Explain database tables.
14. Conclude with future enhancements.

## Short 2-Minute Explanation

SmartRent is a house rental management system developed using PHP and MySQL. It has three roles: Admin, Owner, and Tenant. Tenants can browse properties, filter and sort listings, save homes, contact owners, and request visits. Owners can add properties, upload images, edit listings, and manage booking requests. Admins can manage users, properties, bookings, and system status from one dashboard. The system uses PHP sessions for login, PDO for database operations, and MySQL tables for users, properties, bookings, and saved homes. A guided demo tour is included to explain the project step by step during college presentation.

## Viva Questions and Answers

Q1. What is SmartRent?

A. SmartRent is a PHP and MySQL web application for rental property search and management.

Q2. What are the user roles?

A. Admin, Owner, and Tenant.

Q3. Which database is used?

A. MySQL.

Q4. Which backend language is used?

A. PHP.

Q5. How is login maintained?

A. Login is maintained using PHP sessions.

Q6. How are SQL queries executed safely?

A. The project uses PDO prepared statements.

Q7. What is the purpose of saved_properties table?

A. It stores tenant shortlisted properties.

Q8. Where are uploaded images stored?

A. Uploaded images are stored in `uploads/properties`.

Q9. What can admin control?

A. Admin can control users, roles, properties, and bookings.

Q10. What is the main advantage of this project?

A. It provides a complete rental workflow with simple technology and role-based management.
