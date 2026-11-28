# 🏠 Manzill — Home Shifting & Relocation Web Application

> A full-stack PHP web application for managing home shifting and relocation services, built with PHP, MySQL (MariaDB), and Bootstrap 5.

---

## 📋 Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Database Schema](#database-schema)
- [Project Structure](#project-structure)
- [Getting Started](#getting-started)
- [Configuration](#configuration)
- [Usage](#usage)
- [Screenshots](#screenshots)
- [Contributing](#contributing)

---

## 📌 About the Project

**Manzill** is a web-based Home Shifting Management System that connects customers looking to relocate with an admin-managed fleet of vehicles and relocation services. Users can browse available services, place bookings, and submit feedback — while admins manage the full lifecycle from service listings and vehicle assignment to booking approval.

---

## ✨ Features

### 👤 User Side
- User registration & login (with bcrypt-hashed passwords)
- Browse available relocation services (Furniture Moving, Pack & Move, Full Relocation, Box Moving, BHK Shifting)
- Book a service with pick-up/drop address, date, time, and landmark
- View booking history and status (Pending / Approved)
- Submit feedback after service completion
- Contact form for inquiries

### 🛠️ Admin Side
- Secure admin login (session-based)
- Dashboard with booking, user, vehicle, and service stats
- Add / manage services with image uploads
- Add / manage vehicle fleet
- Assign vehicles to approved bookings
- View all user bookings and update statuses
- View feedback from users

---

## 🧰 Tech Stack

| Layer      | Technology                              |
|------------|-----------------------------------------|
| Frontend   | HTML5, CSS3, Bootstrap 5, JavaScript    |
| Backend    | PHP 8.2 (procedural + OOP MySQLi)       |
| Database   | MySQL / MariaDB 10.4 (`rakdb`)          |
| Server     | Apache (XAMPP / WAMP recommended)       |
| Libraries  | Owl Carousel, Animate.css, Font Awesome, Bootstrap Icons, Tempus Dominus |

---

## 🗄️ Database Schema

Database name: **`rakdb`**

| Table        | Description                                      |
|--------------|--------------------------------------------------|
| `admin`      | Admin credentials (email + bcrypt password)      |
| `register`   | Registered user accounts                         |
| `service`    | Available shifting services with pricing         |
| `bookdetail` | Customer booking records with status tracking    |
| `assigned`   | Vehicle-to-booking assignment records            |
| `vehicle`    | Fleet of vehicles with type, model, capacity     |
| `feedback`   | Public feedback submitted via contact form       |
| `ufeedback`  | User-specific feedback after service completion  |

### Entity Relationships

```
register (UserId) ──< bookdetail (user_id)
bookdetail (Book_id) ──< assigned (BookId)
vehicle (Vid) ──< assigned (vid)
service (serviceId) ──< bookdetail (service_Id)
service (serviceId) ──< assigned (serviceId)
```

---

## 📁 Project Structure

```
HomeShifting/
├── connects.php              # Database connection helper
├── Admin_login.php           # Admin login page
├── ALogin_check.php          # Admin login validation
├── AdminDash.php             # Admin dashboard
├── admindashboard.php        # Extended admin dashboard view
├── admin_logout.php          # Admin session logout
├── addService.php            # Admin: Add new service
├── add_service_check.php     # Admin: Save new service
├── addVehicle.php            # Admin: Add new vehicle
├── add_vehicle_save.php      # Admin: Save new vehicle
├── allactions.php            # Admin: Booking actions (approve/reject)
├── assign_vehicle.php        # Admin: Assign vehicle to booking
├── assigned.php              # Admin: View assigned vehicles
├── al.php                    # Admin: All bookings list
├── contact.php               # Contact / feedback page (public)
├── booking_check.php         # Booking form handler
├── about.html                # About page
├── booking.html              # Booking form page
├── contact.html              # Contact page
├── 404.html                  # Custom 404 error page
├── css/                      # Compiled Bootstrap + custom styles
├── js/                       # JavaScript files
├── img/                      # Static images and favicon
├── image/                    # Content images
├── lib/                      # Third-party libraries (Owl Carousel, etc.)
├── scss/                     # Bootstrap SCSS source files
├── uploads/                  # Uploaded service & vehicle images
└── rakdb_(1).sql             # Full database dump (import this to set up DB)
```

---

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/) installed
- PHP >= 8.0
- MySQL / MariaDB >= 10.4
- A web browser

### Installation

1. **Clone or download the repository**
   ```bash
   git clone https://github.com/your-username/HomeShifting.git
   ```

2. **Move the project to your server root**
   ```
   # For XAMPP:
   C:\xampp\htdocs\HomeShifting\

   # For WAMP:
   C:\wamp64\www\HomeShifting\
   ```

3. **Import the database**
   - Start Apache and MySQL from XAMPP/WAMP Control Panel
   - Open **phpMyAdmin** → `http://localhost/phpmyadmin`
   - Create a new database named **`rakdb`**
   - Click **Import** → select `rakdb_(1).sql` → click **Go**

4. **Open the application**
   ```
   http://localhost/HomeShifting/
   ```

---

## ⚙️ Configuration

The database connection is configured in [`connects.php`](connects.php):

```php
function connectdb() {
    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";       // ← Set your MySQL password here
    $db     = "rakdb";
    return new mysqli($dbhost, $dbuser, $dbpass, $db);
}
```

> [!IMPORTANT]
> Change `$dbpass` to match your local MySQL password if it is not empty.

---

## 🧭 Usage

### Admin Access
| Field    | Value                    |
|----------|--------------------------|
| URL      | `/Admin_login.php`       |
| Email    | `rakshitat@gmail.com`    |
| Password | *(set in DB via bcrypt)* |

### User Access
- Register at the registration page
- Login and browse services
- Select a service and fill in booking details
- Track booking status from your dashboard

### Service Types Available

| Service ID | Service Name       | Price (₹)  |
|------------|--------------------|-----------|
| S001       | Furniture Moving   | ₹2,000    |
| S002       | Pack & Move        | ₹6,000    |
| S003       | Full Relocation    | ₹10,000   |
| S004       | Box Moving         | ₹2,000    |
| S005       | BHK Shifting       | ₹6,000    |

---

## 🔒 Security Notes

- Passwords are hashed using **bcrypt** (`password_hash` / `$2y$10$...`)
- Forms use **CSRF token validation**
- Inputs are sanitized via `htmlspecialchars`, `stripslashes`, and `trim`
- SQL queries use **prepared statements** (MySQLi)
- Admin and user areas are **session-protected**

> [!WARNING]
> Before deploying to production:
> - Set a strong MySQL password
> - Disable `display_errors` in `php.ini`
> - Remove `error_log.txt` from public access
> - Use HTTPS

---

## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you'd like to change.

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m 'Add my feature'`
4. Push to the branch: `git push origin feature/my-feature`
5. Open a Pull Request

---

## 👩‍💻 Author

**Rakshita** — Home Shifting Management System  
Built with PHP, MySQL & Bootstrap 5

---

## 📄 License

This project is for academic/educational use. Feel free to use and modify it.
