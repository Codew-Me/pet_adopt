-- Pet Adoption Database
-- Import this file into phpMyAdmin

CREATE DATABASE IF NOT EXISTS pet_adoption;
USE pet_adoption;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pets table
CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species VARCHAR(50) NOT NULL,
    breed VARCHAR(100),
    age INT,
    gender ENUM('Male', 'Female') NOT NULL,
    size ENUM('Small', 'Medium', 'Large') NOT NULL,
    color VARCHAR(50),
    description TEXT,
    medical_info TEXT,
    vaccination_status ENUM('Complete', 'Partial', 'None') DEFAULT 'None',
    status ENUM('Available', 'Adopted', 'Pending') DEFAULT 'Available',
    image_url VARCHAR(255),
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id)
);

-- Adoption requests table
CREATE TABLE adoption_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approval_date TIMESTAMP NULL,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    replied_at TIMESTAMP NULL,
    admin_reply TEXT
);

-- Insert default admin user (password: admin123)
-- Password hash generated using PHP password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, email, password, full_name, user_type) VALUES 
('admin', 'admin@petadoption.com', '$2y$10$YourNewHashWillBeGeneratedByScript', 'System Administrator', 'admin');

-- Insert sample pets
INSERT INTO pets (name, species, breed, age, gender, size, color, description, vaccination_status, image_url, added_by) VALUES
('Buddy', 'Dog', 'Golden Retriever', 3, 'Male', 'Large', 'Golden', 'Friendly and energetic dog, great with kids!', 'Complete', 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=400', 1),
('Luna', 'Cat', 'Persian', 2, 'Female', 'Medium', 'White', 'Calm and affectionate cat, loves to cuddle.', 'Complete', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400', 1),
('Max', 'Dog', 'German Shepherd', 4, 'Male', 'Large', 'Brown/Black', 'Well-trained guard dog, loyal and protective.', 'Complete', 'https://images.unsplash.com/photo-1589941013453-ec89f33b5e95?w=400', 1),
('Whiskers', 'Cat', 'Tabby', 1, 'Male', 'Small', 'Orange', 'Playful kitten, very active and curious.', 'Partial', 'https://images.unsplash.com/photo-1596854407944-bf87f6fdd49e?w=400', 1),
('Bella', 'Dog', 'Labrador', 2, 'Female', 'Medium', 'Black', 'Sweet and gentle, perfect family pet.', 'Complete', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=400', 1);
