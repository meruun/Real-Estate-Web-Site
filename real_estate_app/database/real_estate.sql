-- Real Estate Database Schema
-- This file creates all tables needed for the Real Estate Listing Website

CREATE DATABASE IF NOT EXISTS real_estate_db;
USE real_estate_db;

-- Users table (Member 2 - User Accounts & Authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    phone VARCHAR(20),
    avatar_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    reset_token VARCHAR(255),
    reset_token_expiry DATETIME,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Properties table (Member 1 - Property Listings)
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(12, 2) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    bedrooms INT DEFAULT 0,
    bathrooms DECIMAL(3, 1) DEFAULT 0,
    area_sqft INT DEFAULT 0,
    year_built INT,
    property_type ENUM('house', 'apartment', 'condo', 'townhouse', 'land', 'commercial') DEFAULT 'house',
    status ENUM('for_sale', 'for_rent', 'sold', 'rented', 'pending') DEFAULT 'for_sale',
    featured BOOLEAN DEFAULT FALSE,
    image_url VARCHAR(255),
    image_gallery TEXT,
    amenities TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_property_type (property_type),
    INDEX idx_status (status),
    INDEX idx_price (price),
    INDEX idx_location (city, state)
);

-- Search filters table (Member 3 - Search & Filter)
CREATE TABLE IF NOT EXISTS search_filters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    filter_name VARCHAR(100) NOT NULL,
    min_price DECIMAL(12, 2) DEFAULT 0,
    max_price DECIMAL(12, 2) DEFAULT 999999999.99,
    bedrooms INT DEFAULT 0,
    bathrooms DECIMAL(3, 1) DEFAULT 0,
    min_area INT DEFAULT 0,
    max_area INT DEFAULT 999999,
    property_type VARCHAR(50),
    status VARCHAR(50),
    city VARCHAR(100),
    state VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Site content table (Member 4 - UI/UX & Integration)
CREATE TABLE IF NOT EXISTS site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section VARCHAR(100) NOT NULL UNIQUE,
    content TEXT,
    is_editable BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Favorites table (Additional feature for users to save favorite properties)
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    property_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, property_id)
);

-- Property views tracking
CREATE TABLE IF NOT EXISTS property_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT,
    user_id INT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Contact requests/inquiries
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT,
    status ENUM('new', 'contacted', 'closed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role, phone, is_active, email_verified) VALUES
('Admin User', 'admin@realestate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '+1 (555) 123-4567', TRUE, TRUE);

-- Insert sample user (password: user123)
INSERT INTO users (name, email, password, role, phone, is_active, email_verified) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1 (555) 987-6543', TRUE, TRUE),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '+1 (555) 456-7890', TRUE, TRUE);

-- Insert default site content
INSERT INTO site_content (section, content, is_editable) VALUES
('welcome_heading', 'Find Your Dream Home', FALSE),
('welcome_text', 'Browse through thousands of properties and find the perfect match for your needs.', FALSE),
('about_us', 'We are a leading real estate platform connecting buyers and sellers. Our mission is to make finding your perfect home as easy and enjoyable as possible.', TRUE),
('footer_text', '© 2023 Real Estate App. All rights reserved.', FALSE),
('contact_email', 'info@realestateapp.com', TRUE),
('contact_phone', '+1 (555) 123-4567', TRUE),
('office_address', '123 Main Street, City, State 12345', TRUE),
('privacy_policy', 'Your privacy is important to us. We protect your personal information and use it only for providing our services.', TRUE),
('terms_of_service', 'By using our service, you agree to our terms and conditions. Please read them carefully.', TRUE);

-- Insert sample properties
INSERT INTO properties (title, description, price, address, city, state, zip_code, bedrooms, bathrooms, area_sqft, year_built, property_type, status, featured, image_url, user_id) VALUES
('Beautiful Family Home', 'Spacious 4-bedroom home with modern amenities, large backyard, and updated kitchen. Perfect for families looking for comfort and style. Located in a quiet neighborhood with excellent schools nearby.', 450000.00, '123 Maple Street', 'Springfield', 'IL', '62701', 4, 3.0, 2500, 2005, 'house', 'for_sale', TRUE, 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 1),
('Modern Downtown Apartment', 'Luxurious apartment in the heart of downtown with stunning city views, high-end finishes, and concierge service. Walking distance to restaurants, shopping, and entertainment.', 1200.00, '456 Oak Avenue', 'Chicago', 'IL', '60601', 2, 2.0, 1200, 2018, 'apartment', 'for_rent', TRUE, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 1),
('Charming Cottage', 'Cozy 2-bedroom cottage with character, recently renovated with new appliances and a beautiful garden. Perfect for first-time homebuyers or as a vacation home.', 275000.00, '789 Pine Road', 'Evanston', 'IL', '60201', 2, 1.5, 1500, 1950, 'house', 'for_sale', FALSE, 'https://images.unsplash.com/photo-1449844908441-8829872d2607?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 2),
('Luxury Waterfront Condo', 'Stunning waterfront condo with panoramic views, premium amenities, and direct beach access. Features include granite countertops, hardwood floors, and a spacious balcony.', 850000.00, '101 Beach Drive', 'Miami', 'FL', '33139', 3, 2.5, 1800, 2015, 'condo', 'for_sale', TRUE, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 1),
('Urban Townhouse', 'Modern townhouse in the trendy arts district. Open floor plan with exposed brick, high ceilings, and rooftop terrace with city views. Recently updated with smart home features.', 625000.00, '202 Artsy Lane', 'Austin', 'TX', '78701', 3, 2.5, 2200, 2010, 'townhouse', 'for_sale', FALSE, 'https://images.unsplash.com/photo-1513584684374-8bab748fbf90?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 2),
('Suburban Ranch Home', 'Single-level living at its finest. This ranch home features an open concept living area, updated kitchen, and a large backyard with a patio. Perfect for those looking for accessibility and convenience.', 375000.00, '303 Ranch Road', 'Phoenix', 'AZ', '85001', 3, 2.0, 1900, 1995, 'house', 'for_sale', FALSE, 'https://images.unsplash.com/photo-1574362848149-11496d93a7c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 3);

-- Insert sample search filters
INSERT INTO search_filters (user_id, filter_name, min_price, max_price, bedrooms, bathrooms, property_type, city, state) VALUES
(2, 'Affordable Homes', 100000, 300000, 2, 1.0, 'house', 'Springfield', 'IL'),
(2, 'Luxury Apartments', 2000, 5000, 1, 1.0, 'apartment', 'Chicago', 'IL'),
(3, 'Family Homes', 300000, 600000, 3, 2.0, 'house', NULL, NULL),
(3, 'Waterfront Properties', 500000, 1000000, 2, 1.5, 'condo', 'Miami', 'FL');

-- Insert sample favorites
INSERT INTO favorites (user_id, property_id) VALUES
(2, 1),
(2, 3),
(3, 4),
(3, 5);

-- Insert sample property views
INSERT INTO property_views (property_id, user_id, ip_address) VALUES
(1, 2, '192.168.1.1'),
(1, 3, '192.168.1.2'),
(1, NULL, '192.168.1.3'),
(2, 2, '192.168.1.1'),
(3, 3, '192.168.1.2'),
(4, NULL, '192.168.1.4'),
(4, 2, '192.168.1.1'),
(5, 3, '192.168.1.2');

-- Insert sample inquiries
INSERT INTO inquiries (property_id, user_id, name, email, phone, message, status) VALUES
(1, 2, 'John Doe', 'john@example.com', '+1 (555) 987-6543', 'I am interested in this property. When can I schedule a viewing?', 'new'),
(1, 3, 'Jane Smith', 'jane@example.com', '+1 (555) 456-7890', 'Could you provide more information about the school district?', 'contacted'),
(4, 2, 'John Doe', 'john@example.com', '+1 (555) 987-6543', 'Is this property available for immediate move-in?', 'new');