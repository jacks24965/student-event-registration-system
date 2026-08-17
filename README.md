# Student Event Registration System

A complete web-based event registration system for students, built with PHP, MySQL, HTML/CSS, and JavaScript.

## Features

- **Home Page** - Displays 5 upcoming events with details and register buttons
- **Registration Form** - Collects student information with real-time JavaScript validation
- **Dynamic Fee Calculation** - Automatically calculates registration fees based on event and participant count
- **Server-Side Processing** - PHP handles form submission with full server-side validation
- **MySQL Storage** - All registrations stored in a relational database
- **Admin Panel** - View all registrations with statistics dashboard

## Technologies

- HTML5 / CSS3
- PHP 7.x / 8.x
- MySQL / MariaDB
- JavaScript (vanilla)
- XAMPP (local development)

## Setup Instructions

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (includes PHP and MySQL)

### Step-by-Step Setup

1. **Copy the project folder** to your XAMPP htdocs directory:
   `
   C:\xampp\htdocs\student-event-registration\
   `

2. **Start XAMPP**:
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

3. **Create the database**:
   - Open your browser and go to http://localhost/phpmyadmin
   - Click on the **SQL** tab
   - Paste the contents of setup.sql and click **Go**
   - Or use the command line:
     `
     mysql -u root < setup.sql
     `

4. **Verify the database connection**:
   - Make sure db_config.php has the correct credentials:
     `php
     System.Management.Automation.Internal.Host.InternalHost = "localhost";
      = "root";
      = "";  // default XAMPP has no password
      = "event_registration";
     `

5. **Open the website**:
   `
   http://localhost/student-event-registration/
   `

## Project Structure

`
student-event-registration/
├── index.php                  # Home page with event listings
├── register.php               # Registration form
├── process_registration.php   # PHP form processor (POST handler)
├── registrations.php          # Admin page - view all registrations
├── db_config.php              # Database connection settings
├── setup.sql                  # Database & table creation script
├── css/
│   └── style.css              # All styling
├── js/
│   └── script.js              # Client-side validation & dynamic features
└── README.md                  # This file
`

## JavaScript Features (Minimum 2 Required)

1. **Form Validation** - Real-time field validation on blur, email format check, student ID format, phone number format
2. **Dynamic Fee Calculation** - Automatically updates fee per participant and total cost based on selected event and number of participants
3. **Dynamic Participant Display** - Shows participant count in real-time as the user types
4. **Toast Notifications** - Shows success/error messages without page refresh

## Database Schema

`sql
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    event VARCHAR(100) NOT NULL,
    participants INT NOT NULL DEFAULT 1,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP
);
`

## Fee Structure

| Event | Fee per Participant |
|-------|-------------------|
| Web Development Workshop | RM15 |
| JavaScript Workshop | RM10 |
| UI/UX Design Seminar | RM20 |
| Python for Beginners | RM12 |
| Database Design Bootcamp | RM18 |
