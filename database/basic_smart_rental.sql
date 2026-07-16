CREATE DATABASE IF NOT EXISTS basic_smart_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE basic_smart_rental;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS saved_properties;
DROP TABLE IF EXISTS properties;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    role ENUM('admin', 'owner', 'tenant') NOT NULL DEFAULT 'tenant',
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    bedrooms INT NOT NULL DEFAULT 1,
    bathrooms INT NOT NULL DEFAULT 1,
    area_sqft INT NOT NULL DEFAULT 0,
    type ENUM('apartment', 'house', 'villa', 'studio') NOT NULL DEFAULT 'apartment',
    image_url TEXT NULL,
    description TEXT NULL,
    status ENUM('active', 'booked', 'unavailable') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_properties_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    tenant_id INT NOT NULL,
    visit_date DATE NOT NULL,
    message TEXT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_tenant FOREIGN KEY (tenant_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE saved_properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_saved_property (user_id, property_id),
    CONSTRAINT fk_saved_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_saved_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (id, name, email, phone, role, password) VALUES
(1, 'System Admin', 'admin@smartrent.local', '9000000001', 'admin', 'sha256$e86f78a8a3caf0b60d8e74e5942aa6d86dc150cd3c03338aef25b7d2d7e3acc7'),
(2, 'Ravi Kumar', 'owner@smartrent.local', '9000000002', 'owner', 'sha256$553feacf899a72916b2b50e4c95f587a06d6d1b8b4e6b433beb5fea315d0acb0'),
(3, 'Priya Sharma', 'tenant@smartrent.local', '9000000003', 'tenant', 'sha256$556062553bf8fd1b3a295bbc956975943f33f3228b63446df12a75c0144d57db'),
(4, 'Anita Rao', 'anita.owner@example.com', '9000000004', 'owner', 'sha256$553feacf899a72916b2b50e4c95f587a06d6d1b8b4e6b433beb5fea315d0acb0');

INSERT INTO properties (id, owner_id, title, city, address, price, bedrooms, bathrooms, area_sqft, type, image_url, description, status) VALUES
(1, 2, 'Sunny 2 BHK Near Metro', 'Bangalore', 'Indiranagar, Bangalore', 22000, 2, 2, 950, 'apartment', 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=900&q=80', 'Bright apartment with modular kitchen, balcony, lift, parking, and quick access to metro station.', 'active'),
(2, 2, 'Family House With Garden', 'Chennai', 'Anna Nagar, Chennai', 28000, 3, 2, 1450, 'house', 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=900&q=80', 'Independent family house with garden, covered parking, borewell, and quiet residential surroundings.', 'active'),
(3, 2, 'Compact Studio For Students', 'Hyderabad', 'Madhapur, Hyderabad', 12500, 1, 1, 420, 'studio', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80', 'Furnished studio close to IT offices, colleges, restaurants, and public transport.', 'active'),
(4, 4, 'Premium Villa In Gated Community', 'Pune', 'Baner, Pune', 52000, 4, 4, 2600, 'villa', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80', 'Spacious villa with private terrace, clubhouse access, security, garden, and two-car parking.', 'active'),
(5, 4, 'Budget 1 BHK Apartment', 'Coimbatore', 'Peelamedu, Coimbatore', 10500, 1, 1, 610, 'apartment', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80', 'Affordable apartment suitable for working professionals. Includes water supply and bike parking.', 'active'),
(6, 4, 'Lake View 3 BHK Flat', 'Kochi', 'Marine Drive, Kochi', 36000, 3, 3, 1600, 'apartment', 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80', 'Airy lake-facing apartment with large living room, balcony, security, power backup, and lift.', 'booked');

INSERT INTO bookings (property_id, tenant_id, visit_date, message, status) VALUES
(1, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'I would like to visit in the evening if possible.', 'pending'),
(4, 3, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Interested in family rental. Please share visit availability.', 'approved');

INSERT INTO saved_properties (user_id, property_id) VALUES
(3, 1),
(3, 4);