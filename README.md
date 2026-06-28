# GymCRM - Enterprise Gym Management System (Laravel 13 & Tailwind 4)

GymCRM is a commercial-grade, multi-branch, dynamic SaaS Gym Management System built with Laravel 13, PHP 8.4, Tailwind CSS 4, jQuery, Chart.js, SweetAlert2, and MySQL.

---

## Technical Stack & Architecture
- **Backend Framework**: Laravel 13.17
- **Database**: MySQL 8.x
- **Role Permissions**: Spatie Laravel Permission
- **API Token Security**: Laravel Sanctum (Mobile Member/Trainer Apps ready)
- **Design Pattern**: Service-Repository Layer separating core billing, scanning, and renewal operations
- **Front Layout**: Dynamic Database-backed CMS Settings

---

## Features Implemented
1. **Dynamic CMS & Homepage**: Fully editable from the Admin settings, featuring sliders, package grids, testimonials, policies, and a live JQuery BMI Calculator.
2. **Unified Dashboard Portal**:
   - **Admin/Staff View**: Multi-branch overview metrics, revenue and expenses Chart.js graphs, 7-day check-in logs, and quick modal triggers (Add Member, Generate Invoice, Collect Payment).
   - **Member View**: Active subscription details, assigned exercises check-list, diet structure calories count, daily water log tracker, and bodyweight progression graphs.
   - **Trainer View**: Assigned clients list, coaching rating, count of custom workout/diet templates.
3. **Billing & Invoices**: Custom GST calculation, partial billing receipt loggers.
4. **Attendance System**: Automatic checking threshold (Present vs Late status), QR code entry code emulator.
5. **REST API (V1)**: Sanctum token generation for mobile integration (`/api/v1/auth/login`, `/api/v1/member/profile`, `/api/v1/trainer/dashboard`, etc.).

---

## Installation & Setup Instructions

### 1. Prerequisites
Ensure you have the following installed on your system (tested on Windows XAMPP environment):
- **PHP**: `8.3` or `8.4` (Current environment: `PHP 8.4.0`)
- **Composer**: `2.x`
- **Node.js**: `v22` & `npm`
- **MySQL / MariaDB**: (via XAMPP Control Panel)

### 2. Configure Database & Environment
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Open phpMyAdmin or your MySQL client and create a database named `gymcrm`:
   ```sql
   CREATE DATABASE gymcrm;
   ```
3. Edit the `.env` file in the project root and ensure database variables match your MySQL setup:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gymcrm
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 3. Install & Migrate
1. Generate the Application Key:
   ```bash
   php artisan key:generate
   ```
2. Run database migrations:
   ```bash
   php artisan migrate:fresh
   ```
3. Seed default roles, permissions, workout categories, membership plans, and user profiles:
   ```bash
   php artisan db:seed
   ```

### 4. Running the Project
1. Start the Laravel Local Server:
   ```bash
   php artisan serve
   ```
2. Open your browser and navigate to `http://127.0.0.1:8000`.

---

## Seeded Login Credentials (For Testing)

| Role | Email Address | Password | Features Accessible |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@gymcrm.com` | `password` | Complete Dashboard, Invoices, CMS & Settings Customizer |
| **Trainer** | `trainer@gymcrm.com` | `password` | Assigned trainees lists, Workout & Diet templates |
| **Member** | `member@gymcrm.com` | `password` | Active plan status, daily water intake logs, assigned meals |

---

## Running Automated Tests
To run the PHPUnit feature tests for Auth and Memberships:
```bash
php artisan test
```
All tests should pass successfully:
```bash
Tests:  6 passed (11 assertions)
```
