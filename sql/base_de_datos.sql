CREATE DATABASE IF NOT EXISTS mi_plataforma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mi_plataforma;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('profesor','estudiante') NOT NULL DEFAULT 'estudiante'
);

CREATE TABLE clases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  content TEXT,
  filename VARCHAR(255),
  author_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tareas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  description TEXT,
  due_date DATE NULL,
  author_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE entregas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  task_id INT,
  student_id INT,
  content TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
