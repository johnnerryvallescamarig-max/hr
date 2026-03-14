CREATE DATABASE IF NOT EXISTS hr1;
USE hr1;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','hr','manager') DEFAULT 'hr',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (replace hash with actual password_hash('password', PASSWORD_DEFAULT))
INSERT INTO users (username, password, role) VALUES ('admin', '$2y$12$DjY2JAevOgR3cXySkd1H8.fB4xCIMXIfzOtnt3TfyaGzatzyMpUsG', 'admin');

-- Applicants table
CREATE TABLE IF NOT EXISTS applicants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  address TEXT,
  position VARCHAR(100) NOT NULL,
  resume VARCHAR(255),
  status ENUM('Pending','For Interview','Hired','Rejected') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Interviews table
CREATE TABLE IF NOT EXISTS interviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  applicant_id INT NOT NULL,
  interview_date DATETIME NOT NULL,
  interviewer VARCHAR(100),
  notes TEXT,
  status ENUM('Scheduled','Completed','Cancelled') DEFAULT 'Scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE
);

-- Onboarding (employees)
CREATE TABLE IF NOT EXISTS onboarding (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  position VARCHAR(100),
  department VARCHAR(100),
  start_date DATE,
  status ENUM('Pending','Completed') DEFAULT 'Pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Onboarding documents
CREATE TABLE IF NOT EXISTS onboarding_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  onboarding_id INT NOT NULL,
  filename VARCHAR(255),
  file_path VARCHAR(255),
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (onboarding_id) REFERENCES onboarding(id) ON DELETE CASCADE
);

-- Performance reviews
CREATE TABLE IF NOT EXISTS performance_reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_name VARCHAR(100) NOT NULL,
  review_period VARCHAR(50),
  score INT CHECK (score >= 0 AND score <= 100),
  comments TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Social recognition
CREATE TABLE IF NOT EXISTS social_recognition (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_name VARCHAR(100) NOT NULL,
  recognition_type VARCHAR(100),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  token VARCHAR(64) NOT NULL,
  expires DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE
);