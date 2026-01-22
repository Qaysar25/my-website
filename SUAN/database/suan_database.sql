-- SUAN Website Database Schema
-- Somali Unity and Awareness Network

-- Create database
CREATE DATABASE IF NOT EXISTS suan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE suan_db;

-- Table: admins (Admin user authentication)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: contact_submissions (Store contact form data)
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread', 'read') DEFAULT 'unread',
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: newsletter_subscribers (Newsletter subscriptions)
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: programs (Dynamic program content)
CREATE TABLE IF NOT EXISTS programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(100),
    category VARCHAR(50),
    image_path VARCHAR(255),
    learn_more_link VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_display_order (display_order),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: site_stats (Dynamic statistics)
CREATE TABLE IF NOT EXISTS site_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_name VARCHAR(50) NOT NULL UNIQUE,
    stat_value VARCHAR(50) NOT NULL,
    stat_label VARCHAR(100) NOT NULL,
    icon VARCHAR(100),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
-- Password is hashed using password_hash() in PHP
INSERT INTO admins (username, password, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@suan.org', 'SUAN Administrator');

-- Insert sample programs
INSERT INTO programs (title, description, icon, category, image_path, display_order, is_active) VALUES
('Community Awareness', 'Raising peace awareness and youth civic participation to educate the community about their roles in building a stable, unified Somalia.', 'users', 'impact', 'assets/images/programs/community.jpg', 1, TRUE),
('Youth Empowerment', 'Cultivating future leaders with mentorship and educational skills. Our programs nurture the organizational capacity and leadership competency.', 'graduation-cap', 'impact', 'assets/images/programs/mentorship.jpg', 2, TRUE),
('Anti-Corruption', 'Advocating for transparency and ethical governance. We empower youth to combat public service delivery and champion integrity in all sectors.', 'scale-balanced', 'impact', 'assets/images/programs/justice.jpg', 3, TRUE),
('Climate Resilience', 'Strengthening resilience against environmental challenges. Promoting sustainable practice as well as adaptation strategies for resilient communities.', 'leaf', 'impact', 'assets/images/programs/climate.jpg', 4, TRUE);

-- Insert sample site statistics
INSERT INTO site_stats (stat_name, stat_value, stat_label, icon, display_order) VALUES
('people_trained', '5,400+', 'People Trained', 'users', 1),
('workshops_held', '120+', 'Workshops Held', 'chalkboard', 2),
('districts_reached', '18+', 'Districts Reached', 'map-pin', 3),
('policy_wins', '15+', 'Policy Wins', 'trophy', 4),
('youth_mentored', '500+', 'Youth Mentored', 'user-graduate', 5),
('areas_reached', '10+', 'Areas Reached', 'location-dot', 6),
('peace_workshops', '50+', 'Peace Workshops', 'handshake', 7),
('active_members', '1,200+', 'Active Members', 'user-group', 8);

-- Create view for active programs
CREATE OR REPLACE VIEW active_programs AS
SELECT * FROM programs 
WHERE is_active = TRUE 
ORDER BY display_order ASC;

-- Create view for unread contacts
CREATE OR REPLACE VIEW unread_contacts AS
SELECT * FROM contact_submissions 
WHERE status = 'unread' 
ORDER BY submitted_at DESC;
