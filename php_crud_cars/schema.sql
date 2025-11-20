-- schema.sql: create database, table and sample rows
CREATE DATABASE IF NOT EXISTS cars_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cars_db;

CREATE TABLE IF NOT EXISTS cars (
  car_id INT AUTO_INCREMENT PRIMARY KEY,
  make VARCHAR(100) NOT NULL,
  model VARCHAR(100) NOT NULL,
  year INT NOT NULL,
  color VARCHAR(50) NOT NULL,
  price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cars (make, model, year, color, price) VALUES
  ('Toyota', 'Corolla', 2018, 'White', 15000.00),
  ('Honda', 'Civic', 2020, 'Black', 18000.00),
  ('Ford', 'Mustang', 2016, 'Red', 25000.00);
