# MediCare Surgery — Surgical Clinic and Medical Center Platform

A full-stack medical and surgical clinic web platform built with PHP and MySQL, featuring specialist surgeon profiles, surgical departments, patient preparation guides, online consultation booking, and a private administration panel.

## Live Demo

https://eman-pro.alwaysdata.net/medicare-surgery/

## Key Features and Pages

- `index.php`: Main medical center showcase with hero visuals, surgical departments overview, trust metrics, and consultation booking callouts.
- `departments.php` / `procedures.php`: Detailed overview of surgical specialties, clinical procedures, and pre- and post-operative care standards.
- `doctors.php`: Directory of specialist surgeons and medical consultants with qualifications and clinical focus areas.
- `book.php` / `appointment.php` and `my-appointments.php`: Online surgical consultation and appointment scheduling backed by MySQL.
- `login.php`: Patient portal with demo account access to review scheduled appointments and medical instructions.
- `admin/login.php`: Private administration panel for managing surgeons, surgical departments, and incoming patient appointments.

## Local Setup (XAMPP)

1. Move the `medicare-surgery` folder into `C:\xampp\htdocs\medicare-surgery`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/medicare-surgery/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Patient Account:** Use the demo login option in the portal or sign in with `patient@medicare.io` / `demo1234`.
- **Admin Panel:** Open `http://localhost/medicare-surgery/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/medicare-surgery/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
