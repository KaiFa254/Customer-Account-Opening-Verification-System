CREATE DATABASE IF NOT EXISTS bankflow_db;
USE bankflow_db;

CREATE TABLE accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  dob DATE,
  id_type VARCHAR(50),
  id_number VARCHAR(100),
  address TEXT,
  account_type VARCHAR(50) NOT NULL,
  balance DECIMAL(10,2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'pending',
  account_number VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);