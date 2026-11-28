<<<<<<< HEAD
# City Clinic - Appointment Management System

A full-stack web application for managing clinic appointments, built with **PHP**, **MySQL**, **HTML/CSS**, and **JavaScript**.

## Features

- **User Registration & Login** – Secure authentication with password hashing
- **Doctor Directory** – Browse available doctors and their specializations
- **Appointment Booking** – Book, edit, and cancel appointments online
- **Responsive Design** – Modern glassmorphism UI that works on all devices
- **Client-side Validation** – JavaScript form validation for a smooth UX

## Tech Stack

- **Backend:** PHP (PDO with prepared statements)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3 (custom properties, glassmorphism), JavaScript
- **Server:** XAMPP (Apache + MySQL)

## Setup Instructions

1. **Install XAMPP** and start Apache + MySQL services
2. **Clone this repository** into your `htdocs` folder:
   ```bash
   git clone https://github.com/waqas760000-source/clinic_appointment-.git
   ```
3. **Import the database:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Import `database.sql` to create the `clinic_db` database
4. **Configure the database connection:**
   - Open `db_connect.php`
   - Update `$port` and `$pass` to match your XAMPP MySQL settings
5. **Open in browser:** `http://localhost/clinic_appointment_project/`

## Project Structure

```
├── index.php              # Homepage
├── login.php              # User login
├── register.php           # User registration
├── doctors.php            # Doctor listing
├── book.php               # Book appointment
├── appointments.php       # View/manage appointments
├── edit_appointment.php   # Edit appointment
├── about.php              # About page
├── services.php           # Services page
├── contact.php            # Contact page
├── logout.php             # Logout handler
├── db_connect.php         # Database connection
├── database.sql           # Database schema + seed data
├── style.css              # Stylesheet
├── script.js              # Client-side validation
└── images/                # Image assets
```

## Screenshots

| Home Page | Doctor Directory | Appointments |
|-----------|-----------------|-------------|
| ![Home](images/hero-banner.jpg) | ![Doctors](images/doctor-consultation.jpg) | ![Appointments](images/appointment-confirmation.jpg) |
=======
# clinic_appointment-
>>>>>>> 4713e653efdc60db3de3a9c10d1468103024f386
