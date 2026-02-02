-- Resort Management System Database
-- Created for XAMPP MySQL

CREATE DATABASE IF NOT EXISTS resort_management;
USE resort_management;

-- Users table for authentication
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'receptionist') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(10) UNIQUE NOT NULL,
    type ENUM('Standard', 'Deluxe', 'Family', 'Suite') NOT NULL,
    status ENUM('Available', 'Occupied', 'Maintenance') DEFAULT 'Available',
    price_per_night DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Guests table
CREATE TABLE guests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    guest_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Checked-in', 'Checked-out') DEFAULT 'Pending',
    total_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Cash', 'GCash', 'Card') NOT NULL,
    payment_date DATE NOT NULL,
    invoice_number VARCHAR(20) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Staff table
CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    role ENUM('Receptionist', 'Housekeeping', 'Manager') NOT NULL,
    shift_schedule VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- password: password

-- Insert sample rooms
INSERT INTO rooms (room_number, type, status, price_per_night, description) VALUES
('101', 'Standard', 'Available', 1500.00, 'Cozy standard room with ocean view'),
('102', 'Standard', 'Available', 1500.00, 'Comfortable standard room'),
('201', 'Deluxe', 'Available', 2500.00, 'Spacious deluxe room with balcony'),
('202', 'Deluxe', 'Occupied', 2500.00, 'Luxury deluxe room'),
('301', 'Family', 'Available', 3500.00, 'Family suite with two bedrooms'),
('302', 'Family', 'Maintenance', 3500.00, 'Large family room'),
('401', 'Suite', 'Available', 5000.00, 'Executive suite with living area'),
('402', 'Suite', 'Available', 5000.00, 'Presidential suite'),
('501', 'Standard', 'Available', 1500.00, 'Budget standard room'),
('502', 'Deluxe', 'Available', 2500.00, 'Deluxe room with garden view');

-- Insert sample guests
INSERT INTO guests (first_name, last_name, email, phone, address) VALUES
('John', 'Doe', 'john.doe@email.com', '+1234567890', '123 Main St, City'),
('Jane', 'Smith', 'jane.smith@email.com', '+1234567891', '456 Oak Ave, Town'),
('Michael', 'Johnson', 'michael.j@email.com', '+1234567892', '789 Pine Rd, Village'),
('Sarah', 'Williams', 'sarah.w@email.com', '+1234567893', '321 Elm St, City'),
('David', 'Brown', 'david.b@email.com', '+1234567894', '654 Maple Dr, Town'),
('Emma', 'Davis', 'emma.d@email.com', '+1234567895', '987 Cedar Ln, Village'),
('James', 'Miller', 'james.m@email.com', '+1234567896', '147 Birch St, City'),
('Olivia', 'Wilson', 'olivia.w@email.com', '+1234567897', '258 Spruce Ave, Town'),
('William', 'Moore', 'william.m@email.com', '+1234567898', '369 Ash Rd, Village'),
('Sophia', 'Taylor', 'sophia.t@email.com', '+1234567899', '741 Walnut St, City');

-- Insert sample staff
INSERT INTO staff (first_name, last_name, email, phone, role, shift_schedule) VALUES
('Alice', 'Cooper', 'alice.c@resort.com', '+1234567800', 'Receptionist', 'Morning 8AM-4PM'),
('Bob', 'Marley', 'bob.m@resort.com', '+1234567801', 'Housekeeping', 'Afternoon 2PM-10PM'),
('Charlie', 'Brown', 'charlie.b@resort.com', '+1234567802', 'Manager', 'Full Day 9AM-5PM'),
('Diana', 'Ross', 'diana.r@resort.com', '+1234567803', 'Receptionist', 'Evening 4PM-12AM'),
('Edward', 'Norton', 'edward.n@resort.com', '+1234567804', 'Housekeeping', 'Morning 6AM-2PM');

-- Insert sample bookings
INSERT INTO bookings (guest_id, room_id, check_in_date, check_out_date, status, total_amount) VALUES
(1, 1, '2024-01-15', '2024-01-17', 'Checked-out', 3000.00),
(2, 3, '2024-01-20', '2024-01-22', 'Confirmed', 5000.00),
(3, 5, '2024-01-25', '2024-01-28', 'Checked-in', 10500.00),
(4, 7, '2024-02-01', '2024-02-03', 'Pending', 10000.00),
(5, 2, '2024-02-05', '2024-02-07', 'Confirmed', 3000.00),
(6, 4, '2024-02-10', '2024-02-12', 'Checked-out', 5000.00),
(7, 6, '2024-02-15', '2024-02-18', 'Pending', 10500.00),
(8, 8, '2024-02-20', '2024-02-22', 'Confirmed', 10000.00),
(9, 9, '2024-02-25', '2024-02-27', 'Checked-in', 3000.00),
(10, 10, '2024-03-01', '2024-03-03', 'Pending', 5000.00);

-- Insert sample payments
INSERT INTO payments (booking_id, amount, payment_method, payment_date, invoice_number) VALUES
(1, 3000.00, 'Card', '2024-01-17', 'INV-001'),
(2, 2500.00, 'GCash', '2024-01-20', 'INV-002'),
(3, 5250.00, 'Cash', '2024-01-25', 'INV-003'),
(4, 5000.00, 'Card', '2024-02-01', 'INV-004'),
(5, 1500.00, 'GCash', '2024-02-05', 'INV-005'),
(6, 5000.00, 'Cash', '2024-02-12', 'INV-006'),
(7, 3500.00, 'Card', '2024-02-15', 'INV-007'),
(8, 5000.00, 'GCash', '2024-02-20', 'INV-008'),
(9, 1500.00, 'Cash', '2024-02-25', 'INV-009'),
(10, 2500.00, 'Card', '2024-03-01', 'INV-010');
