# crud-using-ajax
# Employee Management System

## Overview

The Employee Management System is a web-based application developed using **PHP, MySQL, AJAX, jQuery, Bootstrap, HTML, CSS, and JavaScript**. The system enables administrators to manage employee records through a secure dashboard interface. CRUD (Create, Read, Update, Delete) operations are performed dynamically using AJAX, allowing updates without refreshing the page.

---

## Features

### Authentication System
- User Login
- Session-Based Authentication
- Protected Dashboard Access
- Logout Functionality

### Employee Management
- Add Employee
- View Employee Records
- Update Employee Information
- Delete Employee Records

### Dashboard Statistics
- Total Workforce Count
- Monthly Salary Outflow
- System Status Monitoring

### Security Features
- Session Management
- SQL Injection Prevention using Prepared Statements
- Input Validation
- XSS Protection using `htmlspecialchars()`

### AJAX Functionality
- Create Records Without Refreshing the Page
- Update Records Dynamically
- Delete Records Instantly
- Refresh Dashboard Data Automatically

---

## Technologies Used

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- jQuery

### Backend
- PHP

### Database
- MySQL

### Communication
- AJAX
- JSON

---

## Project Structure

```text
EmployeeManagementSystem/
│
├── dashboard.php
├── addemployee.php
├── updateemployee.php
├── deleteemployee.php
├── login.php
├── logout.php
├── register.php
├── db.php
├── script.js
├── style.css
└── README.md
```

---

## Database Schema

### Database Name

```sql
employee_management
```

### Employees Table

```sql
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    salary DECIMAL(10,2)
);
```

### Users Table

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

---

## Installation Guide

### Step 1: Install XAMPP

Install:
- Apache
- MySQL

Start both services from the XAMPP Control Panel.

---

### Step 2: Create Database

Open:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
employee_management
```

Run the SQL scripts provided above to create the required tables.

---

### Step 3: Configure Database Connection

Create a file named `db.php`

```php
<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "employee_management";

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>
```

---

### Step 4: Place Project in XAMPP

Move the project folder to:

```text
C:\xampp\htdocs\
```

Example:

```text
C:\xampp\htdocs\EmployeeManagementSystem
```

---

### Step 5: Run the Project

Open your browser and visit:

```text
http://localhost/EmployeeManagementSystem
```

---

## Application Workflow

### Add Employee

```text
User Fills Form
       ↓
AJAX Request
       ↓
addemployee.php
       ↓
MySQL Database
       ↓
JSON Response
       ↓
Dashboard Updates Automatically
```

### Update Employee

```text
User Clicks Edit
       ↓
Employee Data Loaded Into Modal
       ↓
AJAX Request
       ↓
updateemployee.php
       ↓
Database Updated
       ↓
Dashboard Refreshes
```

### Delete Employee

```text
User Clicks Delete
       ↓
Confirmation Prompt
       ↓
deleteemployee.php
       ↓
Record Deleted
       ↓
Dashboard Refreshes
```

---

## AJAX Implementation

### Add Employee Request

```javascript
$.ajax({
    url: "addemployee.php",
    type: "POST",
    data: $("#addEmployeeForm").serialize(),
    dataType: "json",
    success: function(data){
        if(data.success){
            refreshDashboardData();
        }
    }
});
```

### Sample JSON Response

```json
{
    "success": true
}
```

---

## Security Measures

### Prepared Statements

```php
$stmt = $conn->prepare(
"INSERT INTO employees
(name, email, department, salary)
VALUES (?, ?, ?, ?)"
);
```

Prevents SQL Injection attacks.

### Password Hashing

```php
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);
```

Stores encrypted passwords instead of plain text passwords.

### XSS Protection

```php
htmlspecialchars($row['name']);
```

Prevents malicious scripts from executing in the browser.

---

## Future Improvements

- Employee Search Functionality
- Employee Profile Pictures
- Pagination
- Role-Based Access Control
- Email Notifications
- Export Records to PDF and Excel
- Attendance Management Module
- Payroll Management Module

---

## Learning Outcomes

Through this project, the following concepts were implemented and practiced:

- PHP CRUD Operations
- MySQL Database Management
- AJAX Requests
- JSON Data Handling
- Session Authentication
- Form Validation
- Bootstrap UI Development
- jQuery DOM Manipulation
- Secure Database Queries
- Dynamic Dashboard Updates

---

## Author

**Badiaa Asif**

Backend Development Internship Project

---

## License

This project is developed for educational and learning purposes.
