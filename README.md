# DJ Management System

DJ Management System is a PHP and MySQL web application for discovering DJs, selecting event options, creating bookings, and managing user activity.

This project includes:
- User registration and login
- DJ catalog with images, pricing, descriptions, and package details
- Direct booking flow with event options
- Booking history page
- Contact and feedback modules
- CSRF protection and server-side validation for critical forms

## Tech Stack

- Backend: PHP (mysqli)
- Database: MySQL or MariaDB
- Frontend: HTML, CSS, JavaScript
- Local server (recommended): XAMPP (Apache + MySQL)

## Project Structure

- index.php: Landing page
- book-dj.php: DJ listing and booking options form
- book.php: Booking submission handler
- my-bookings.php: User booking history
- login.php: Login flow
- register.php: Registration flow
- feedback.php: Feedback form and DB write
- contact.php: Contact form and DB write
- users.php: Logged-in user dashboard
- includes/db.php: Database connection bootstrap
- includes/security.php: CSRF, escaping, and validation helpers
- dj.sql: Database schema and seed data

## Prerequisites

- PHP 8.0 or newer
- MySQL 5.7+ or MariaDB 10.3+
- Apache server
- XAMPP recommended on Windows

## Setup on a New Device

### 1. Install XAMPP

Install XAMPP and start:
- Apache
- MySQL

### 2. Copy Project

Place the project folder inside your web root:
- For XAMPP on Windows: C:/xampp/htdocs/dj

### 3. Create and Import Database

Use one of these options.

Option A: phpMyAdmin
1. Open http://localhost/phpmyadmin
2. Create database named dj
3. Import dj.sql

Option B: MySQL CLI
1. Open terminal in project root
2. Run:

mysql -u root -e "CREATE DATABASE IF NOT EXISTS dj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root dj < dj.sql

### 4. Configure Database Credentials

By default, includes/db.php uses:
- host: localhost
- user: root
- password: empty
- database: dj
- port: 3306

You can override with environment variables:
- DB_HOST
- DB_USER
- DB_PASS
- DB_NAME
- DB_PORT

### 5. Open the App

Visit:
- http://localhost/dj/

## Default Data

dj.sql includes:
- Required tables
- Seed DJs with:
	- online image URLs
	- city and genre
	- package descriptions
	- pricing

If the booking page appears empty, confirm DJ records exist:

SELECT COUNT(*) FROM djs;

## Core Booking Flow

1. User signs up or logs in
2. User opens book-dj.php
3. User selects event options:
	 - event type
	 - event date
	 - event time
	 - duration
	 - special request
4. Booking is saved with pending status
5. User reviews entries in my-bookings.php

## Security and Validation

- CSRF tokens on key POST forms
- Server-side validation for booking, feedback, contact, login, and registration
- Prepared statements for database writes
- Output escaping for displayed user data

## Troubleshooting

### Database connection failed

- Verify MySQL is running
- Verify credentials in includes/db.php or environment variables
- Verify dj database exists

### Booking page shows no DJs

- Run: SELECT COUNT(*) FROM djs;
- Re-import dj.sql if needed

### Images not loading

- Internet connection is required for online image URLs
- Local fallback assets are in assets/images

### CSRF invalid request errors

- Refresh page and resubmit form
- Ensure session support is enabled in PHP

## Development Notes

- Legacy cart prototype has been removed from active flow.
- Current booking integration is direct option-based booking.

## License

Use this project for learning, internal demos, and customization.
