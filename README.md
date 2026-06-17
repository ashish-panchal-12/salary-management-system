# Salary Management System

A web-based Salary Management System developed using **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**. This application helps organizations manage employee salary records, calculate payments, and maintain payroll information efficiently.

for Live Demo : http://salarysystem.freedev.app/
Login:
      Username: admin
      Password: admin123

## Features

* Employee Management

  * Add, edit, delete, and view employee details.
* Salary Management

  * Generate and manage employee salary records.
* Payroll Tracking

  * Maintain salary history and payment details.
* Secure Authentication

  * Admin login system for authorized access.
* Database Management

  * Store and retrieve employee and salary information using MySQL.
* Responsive Interface

  * User-friendly dashboard for easy navigation.

## Technologies Used

* Frontend

  * HTML5
  * CSS3
  * JavaScript
  * Bootstrap (if used)

* Backend

  * PHP

* Database

  * MySQL

* Server

  * Apache (XAMPP)

## Project Structure

```text
salary-management/
│
├── config/
├── database/
│   └── salary_db.sql
├── assets/
├── admin/
├── employee/
├── index.php
├── login.php
└── README.md
```

## Installation and Setup

### Prerequisites

* XAMPP
* PHP 7.x or later
* MySQL
* Web Browser

### Step 1: Clone Repository

```bash
git clone https://github.com/ashish-panchal-12/salary-management-system.git
```

### Step 2: Move Project

Copy the project folder into:

```text
C:\xampp\htdocs\
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

* Apache
* MySQL

### Step 4: Create Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database:

```sql
salary_db
```

### Step 5: Import Database

Import the SQL file:

```text
database/salary_db.sql
```

### Step 6: Configure Database Connection

Update database credentials in:

```text
config/db.php
```

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "salary_db";
```

### Step 7: Run Application

Open:

```text
http://localhost/salary-management
```

## Deployment on InfinityFree

### Create Hosting Account

* Register on InfinityFree.
* Create a free hosting account.

### Upload Files

Upload all project files into:

```text
htdocs/
```

### Create Database

Create a MySQL database from the InfinityFree control panel.

### Update Database Configuration

Replace local database credentials in:

```php
config/db.php
```

with your InfinityFree database credentials.

### Import Database

Import `salary_db.sql` using InfinityFree phpMyAdmin.

### Access Website

Visit your assigned InfinityFree domain.

## Screenshots

Add screenshots of:

* Login Page
* Dashboard
* Employee Management
* Salary Records

## Future Enhancements

* PDF Salary Slip Generation
* Email Notifications
* Attendance Integration
* Advanced Reporting
* Role-Based Access Control

## Author

**Ashish Panchal**

GitHub: https://github.com/ashish-panchal-12

## License

This project is developed for educational and learning purposes.
