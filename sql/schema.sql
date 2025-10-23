
-- sql/schema.sql
CREATE DATABASE IF NOT EXISTS veterinaria_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE veterinaria_db;

CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_key VARCHAR(32) UNIQUE NOT NULL,
  name VARCHAR(60) NOT NULL
);
INSERT IGNORE INTO roles (role_key, name) VALUES
 ('admin','Administrador'),
 ('assistant','Asistente de veterinario'),
 ('secretary','Secretaria'),
 ('owner','Dueño (cliente)');

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(token),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS owners (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40),
  email VARCHAR(180),
  address VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  species VARCHAR(60) NOT NULL,
  breed VARCHAR(120),
  sex ENUM('M','F') DEFAULT 'M',
  birthdate DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(255) DEFAULT ''
);
INSERT IGNORE INTO services (id, name, description) VALUES
 (1,'Consulta general','Evaluación clínica básica'),
 (2,'Vacunación','Aplicación de vacunas'),
 (3,'Baño y corte','Servicios de grooming');

CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NOT NULL,
  pet_id INT NOT NULL,
  service_id INT,
  date_time DATETIME NOT NULL,
  notes TEXT,
  status ENUM('scheduled','completed','cancelled') DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
  FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

INSERT INTO users (name,email,password_hash,role_id)
SELECT 'Administrador','admin@vetcare.test', '$2y$10$7j.4w7b7Z8m0H5Yq3Jf4UOq5a8kqk1o9k4Q7t5NQmLQpXx8o7vL/e', id FROM roles WHERE role_key='admin'
ON DUPLICATE KEY UPDATE email=email;
-- contraseña: admin123
