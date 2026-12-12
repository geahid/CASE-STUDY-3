-- Employee Information System
-- Database: employee_db    Main table: employees
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS employee_db;
-- USE employee_db;

DROP TABLE IF EXISTS employees;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift_number INT NOT NULL
);

INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES
('EMP-001', 'Jordan Garcia', 'jordan@example.com', 'Customer Support', 1),
('EMP-002', 'Riley Santos', 'riley@example.com', 'Information Technology', 2),
('EMP-003', 'Alex Morgan', 'alex@example.com', 'Human Resources', 4);
