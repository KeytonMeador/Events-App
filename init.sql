-- Create database
CREATE DATABASE IF NOT EXISTS event_planner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE event_planner;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

-- Single admin user:
-- username: admin
-- password: finalproject
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$Fsvfburg2RL/LVPczaH1Deb6auT8Z0fS6jLsHFOnh92zejQKwEgKC')
ON DUPLICATE KEY UPDATE username=username;

-- Events table
CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  event_date DATETIME NOT NULL,
  location VARCHAR(255) NOT NULL,
  description TEXT NOT NULL
);

-- Registrations table
CREATE TABLE IF NOT EXISTS registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Sample events for testing
INSERT INTO events (title, event_date, location, description) VALUES
('Web Development Masterclass', '2025-12-15 10:00:00', 'San Francisco, CA', 'Learn modern web development with PHP, JavaScript, and databases. This comprehensive masterclass covers everything from basic HTML to advanced backend architecture.'),
('Cloud Computing Workshop', '2025-12-20 14:00:00', 'New York, NY', 'Explore cloud platforms and deployment strategies. Hands-on workshop covering AWS, Azure, and Google Cloud.'),
('Database Design Summit', '2025-12-28 09:00:00', 'Los Angeles, CA', 'Master database design principles and optimization techniques. Perfect for developers and database administrators.');
