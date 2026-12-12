# Employee Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: employee_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: employees

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, employee_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/employee-system/index.php).

## Local URL
http://localhost/employee-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Email is checked with filter_var(FILTER_VALIDATE_EMAIL) and the shift number must be 1, 2, 3, or 4. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".
