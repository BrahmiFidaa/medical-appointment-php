# 🩺 Medical Appointment Booking System
 
A web application that lets patients book medical appointments online and gives an admin a dashboard to manage them. Built with **PHP**, **MySQL**, and vanilla **JavaScript/HTML/CSS** — no framework, so all the logic (backend routing, SQL queries, DOM manipulation) is handwritten.
 
This project was built as a learning project to practice backend fundamentals: server-side PHP, MySQL database design, and connecting a frontend to a PHP API without a framework.
 
---
 
## ✨ Features
 
- **Patients** can:
  - View the list of available doctors
  - See available time slots for a chosen doctor/date
  - Book an appointment
  - View their own appointments (`my-appointments`)
  - Cancel an appointment
- **Admin** can:
  - View and manage all appointments from a dedicated dashboard (`admin.html` / `admin.php`)
---
 
## 🚀 Tech Stack
 
| Layer      | Technology                          |
|------------|---------------------------------------|
| Frontend   | HTML, CSS, vanilla JavaScript         |
| Backend    | PHP (procedural, `mysqli`)            |
| Database   | MySQL                                 |
| Server     | Apache (e.g. via XAMPP/WAMP/MAMP)     |
 
---
 
## 📂 Project Structure
 
```
medical-appointment-php/
├── index.html / index.php              # Landing page
├── appointment.html / appointment.js / appointment.php   # Book an appointment
├── my-appointments.html / my-appointments.php            # View / manage own appointments
├── cancel_appointment.php              # Cancel an appointment (backend endpoint)
├── get_doctors.php                     # Returns the list of doctors (JSON)
├── get_available_times.php             # Returns available time slots for a doctor/date (JSON)
├── admin.html / admin.js / admin.php   # Admin dashboard
├── config.php                          # Database connection settings
├── script.js                           # Shared frontend logic
├── style.css                           # Styling
└── README.md
```
 
---
 
## ⚙️ Getting Started
 
### Prerequisites
 
- A local PHP environment with MySQL, e.g. [XAMPP](https://www.apachefriends.org/), WAMP, or MAMP
- PHP 7.4+ and MySQL 5.7+/8
### 1. Clone the repository
 
```bash
git clone https://github.com/BrahmiFidaa/medical-appointment-php.git
```
 
Place the folder inside your server's web root (e.g. `htdocs/` for XAMPP):
 
```bash
mv medical-appointment-php /path/to/xampp/htdocs/
```
 
### 2. Create the database
 
Create a database named `medical_appointments` in MySQL (via phpMyAdmin or the CLI), then import your schema/seed SQL file if one is included, or create the required tables (doctors, appointments, patients, etc.) matching the queries used in the `.php` files.
 
```sql
CREATE DATABASE medical_appointments;
```
 
> ⚠️ `config.php` currently connects with the default XAMPP credentials (`root` / empty password). For anything beyond local development, create a dedicated MySQL user with a real password and update `config.php` accordingly — never commit real credentials to a public repo.
 
### 3. Configure the database connection
 
Check `config.php` and update it if your MySQL setup differs from the defaults:
 
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'medical_appointments');
```
 
### 4. Run the app
 
Start Apache and MySQL (e.g. from the XAMPP control panel), then open:
 
```
http://localhost/medical-appointment-php/index.html
```
 
---
 
## 🔌 Backend Endpoints
 
| File                        | Description                                  |
|-----------------------------|-----------------------------------------------|
| `get_doctors.php`           | Returns the list of doctors as JSON           |
| `get_available_times.php`  | Returns available time slots for a given doctor/date |
| `appointment.php`           | Creates a new appointment                     |
| `my-appointments.php`       | Returns/manages a patient's own appointments   |
| `cancel_appointment.php`    | Cancels an existing appointment                |
| `admin.php`                 | Backend logic for the admin dashboard          |
 
> Update this table if any endpoint behaves differently from its name (e.g. exact parameters expected).
 
---
 
## 🧭 Roadmap
 
- [ ] User authentication (patient/admin login)
- [ ] Input validation & sanitization (prepared statements everywhere)
- [ ] Email/SMS appointment reminders
- [ ] Responsive design for mobile
- [ ] Move credentials to environment variables
---
 
## 👩‍💻 Author
 
**Fidaa Brahmi**
Feel free to reach out via GitHub for any questions about this project.
 
