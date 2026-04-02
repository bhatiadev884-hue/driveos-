# Drive & Go - Premium Car Rental Application 🚗

A full-stack MVC-style web application built purely with **Core PHP**, **MySQL (PDO)**, and **Bootstrap 5**. Designed specifically to simulate a real-world, production-ready system, managing end-to-end car rentals.

## Features At A Glance

### 🔒 Dual-Role Authentication
- Separate registrations for **Customers** and **Rental Agencies**.
- Secure login using modern `password_hash()` and `password_verify()`.
- Intelligent session management & redirection.

### 🏢 Agency Portal
- **Dashboard Summary:** View fleet size, total bookings, and generated revenue.
- **Inventory Management:** Add new vehicles, specify seating capacities, customize rent pricing, and manage immutable vehicle numbers.
- **Booking Oversight:** Review all customer bookings made specifically on your cars.

### 👤 Customer Portal
- Browse intuitively designed catalogs featuring search and advanced filtering (by car name, seating, price).
- Dynamic JS-based cost estimator on checkout.
- Track past and upcoming trips seamlessly.

### 🛡️ Security implementation
- All MySQL connections strictly enforce **Prepared Statements (PDO)** blocking SQL Injections.
- Complete input sanitization on all POST data structures.
- Role-based middleware function barriers stopping unauthorized URL accesses.

## Local Setup Instructions
If reviewing via XAMPP/WAMP:
1. Copy the `car-rental` folder into your `htdocs` (or `www`) directory.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `database.sql`.
3. The DB config heavily relies on root/empty password. Check `config/database.php` to customize if needed.
4. Launch `http://localhost/car-rental/` in your browser.

## Deployment Notes
See `DEPLOYMENT.md` for a complete step-by-step guide to take this project live on free platforms like InfinityFree or 000WebHost.
