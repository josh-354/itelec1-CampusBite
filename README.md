# itelec1-CampusBite

**Course:** IT-ELEC 1 - IT Elective 1 (PHP)  
**Academic Year / Term:** 1st Semester, A.Y. 2026–2027  
**Class Schedule:** Tuesday and Thursday, 1:30 PM – 4:30 PM  
**Group Name:** CampusBite  
**Scenario:** Campus Canteen (Pre-orders for pickup)  
**Organization:** Food Stall in the UCLM Canteen (*Kusina Ni Juan - Stall 3*)  

---

## 👥 Group Members & Assigned Roles

| Member Name | Assigned Role | Responsibilities |
| :--- | :--- | :--- |
| **Brylle Joshua Nacario** | **Project Lead & Integrator** | Creates and manages the GitHub repository, merges work, tags milestone releases (`m1`–`final`), maintains project schedule & README, and coordinates overall integration. |
| **James Mitchel Ventic** | **Database & Backend Developer** | Handles database schema migrations, Eloquent models & relationships, seeders, transactional logic (`DB::transaction`), backend controllers, and the JSON catalog web service. |
| **Jurenjz Gonzaga** | **Frontend & Blade Developer** | Builds master Blade layout and reusable components (header, navbar, footer), mobile responsiveness, public pages, and management dashboard forms. |
| **Mier Tano** | **QA & Documentation** | Prepares test cases, labeled screenshots, bug tracking, user guide, and the "Changes after feedback" section for milestone submissions. |
| **Kenneth Toledo** | **QA & Documentation** | Prepares test cases, labeled screenshots, bug tracking, user guide, and the "Changes after feedback" section for milestone submissions. |

> **Note on Collaborative Development & Single-Device Setup:**  
> The team developed this project collaboratively in person on a single primary workstation (Project Lead Brylle Joshua Nacario's development laptop). Consequently, all remote git pushes were authenticated through the group lead's GitHub account (`josh-354`). Individual code ownership and task division are preserved by explicitly attributing commit authorship (`--author`) to each respective member on their commits. Every member has at least 5 individual commits authored in their name.

---

## 📋 Project Overview

**CampusBite** is a web-based pre-ordering and food pickup management system built with **Laravel** and **MySQL** tailored specifically for students, faculty, and stall owners at the **University of Cebu Lapu-Lapu and Mandaue (UCLM) Canteen**.

### The Problem
During peak class breaks (11:30 AM to 1:30 PM), students face long, congested queues at canteen stalls. With short 15-to-30 minute break windows between classes, students frequently experience delays or find their desired meals sold out upon reaching the counter.

### The Solution
CampusBite provides a fast, mobile-friendly web system where students can:
1. Browse categorized menu items and daily specials.
2. Place advance pre-orders with designated pickup times.
3. Track their order status in real time (`pending` → `preparing` → `ready_for_pickup` → `completed`).
4. Avoid waiting in lines, ensuring they get their meals promptly between classes.

---

## 💻 Local Setup Instructions

Follow these steps to set up the project on your local development machine:

### 1. Prerequisites
- **PHP** >= 8.2 (Tested on PHP 8.5.12) with PDO, OpenSSL, Mbstring, and MySQL (`pdo_mysql`) extensions enabled.
- **Composer** (PHP Package Manager)
- **MySQL / MariaDB** (via XAMPP or Laragon)
- **Git**

### 2. Clone the Repository
```bash
git clone https://github.com/josh-354/itelec1-CampusBite.git
cd itelec1-CampusBite
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Environment Configuration
Copy `.env.example` to `.env` (never commit your local `.env` file):
```bash
copy .env.example .env
```
Generate an application encryption key:
```bash
php artisan key:generate
```

Ensure your database credentials in `.env` match your local MySQL configuration:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campusbite_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Create Database, Run Migrations and Seeders
Start MySQL in your XAMPP Control Panel, then create the database and seed initial catalog records:
```bash
# In MySQL console / phpMyAdmin: CREATE DATABASE campusbite_db;
php artisan migrate:fresh --seed
```

### 6. Run the Application
Start the development server using either command:
```bash
# Recommended on Windows:
php -S 127.0.0.1:8000 -t public

# Or via Artisan:
php artisan serve
```
Open **[http://localhost:8000](http://localhost:8000)** in your web browser.

---

## 🗂️ Application URL Routing

### Public Routes
- **Home:** `http://localhost:8000/` — Hero banner, featured canteen meals, category navigation cards.
- **About:** `http://localhost:8000/about` — Stall history, UCLM location, canteen setup.
- **Menu Catalog:** `http://localhost:8000/menu` — Live Eloquent search, category filter pills, pagination.
- **Contact Us:** `http://localhost:8000/contact` — Validated feedback form with MySQL persistence.
- **Pre-order Form:** `http://localhost:8000/orders/new` — Express pickup pre-ordering with atomic DB transaction.
- **Order Tracking:** `http://localhost:8000/orders/track` — Order lookup by reference code (`CB-YYYYMMDD-XXXXX`).

### Admin Management Routes (`/admin`)
- **Admin Dashboard:** `http://localhost:8000/admin` — Total items, orders, pending counts, quick shortcuts.
- **Catalog Management:** `http://localhost:8000/admin/menu` — Full CRUD: create, list, edit, and delete with JS confirm.
- **Add Menu Item:** `http://localhost:8000/admin/menu/create` — Form with server-side validation.
- **Edit Menu Item:** `http://localhost:8000/admin/menu/{id}/edit` — Pre-filled form with current data.
- **Order Status Lifecycle:** `http://localhost:8000/admin/orders` — Orders management table with status dropdown and update action.

### Web Service (RESTful API)
- **Catalog API:** `GET http://localhost:8000/api/catalog` — Structured JSON endpoint returning categories, items, and metadata.
- **Filtered API:** `GET http://localhost:8000/api/catalog?category=breakfast` — Category-specific JSON query.

---

## 🗄️ Database Architecture & Eloquent Relationships

The database features 5 core application tables with one-to-many relationships:

1. **`categories`**
   - Has many `MenuItem` records (`$this->hasMany(MenuItem::class)`).
2. **`menu_items`**
   - Belongs to `Category` (`$this->belongsTo(Category::class)`).
   - Has many `OrderItem` records (`$this->hasMany(OrderItem::class)`).
3. **`orders`**
   - Has many `OrderItem` records (`$this->hasMany(OrderItem::class)`).
4. **`order_items`**
   - Belongs to `Order` (`$this->belongsTo(Order::class)`).
   - Belongs to `MenuItem` (`$this->belongsTo(MenuItem::class)`).
5. **`contact_messages`**
   - Stores user inquiries and feedback.

---

## 🚀 Milestone Feature Mapping (R1 - R7)

- **R1 (Laravel & MySQL Setup):** Connected via `.env`, migrations with 1-to-many relationships, seeder with authentic canteen items.
- **R2 (Blade Layout & Components):** Unified Blade layout with responsive header, navbar, and footer partials.
- **R3 (Public Pages):** Home, About, Catalog (Menu with search & filter), and Contact Us (validated form saved to DB).
- **R4 (Orders & DB Transaction):** Pre-order form processed inside `DB::transaction()` updating `orders` and `order_items` tables with reference code tracking.
- **R5 (Management Pages):** Admin dashboard under `/admin` with catalog CRUD and live order status management.
- **R6 (Web Service):** Public JSON API endpoint `/api/catalog` providing catalog data.
- **R7 (Sessions & Security):** Flash messages, cart/reference session handling, CSRF token protection, and environment variable isolation.

---

## 🏷️ Repository & Milestone Release Tags

- **Repository:** [https://github.com/josh-354/itelec1-CampusBite](https://github.com/josh-354/itelec1-CampusBite)
- **Milestone 1:** [`m1`](https://github.com/josh-354/itelec1-CampusBite/tree/m1) — Project Proposal and Group Setup
- **Milestone 2:** [`m2`](https://github.com/josh-354/itelec1-CampusBite/tree/m2) — Database Design, Migrations, Models, and Seeders
- **Milestone 3:** [`m3`](https://github.com/josh-354/itelec1-CampusBite/tree/m3) — Blade Layout, Responsive Public Pages, and Contact Form
- **Milestone 4:** [`m4`](https://github.com/josh-354/itelec1-CampusBite/tree/m4) — Orders & Requests with Atomic Database Transaction
- **Milestone 5:** [`m5`](https://github.com/josh-354/itelec1-CampusBite/tree/m5) — Admin Management CRUD, Order Status Lifecycle, and JSON API
- **Milestone 6 (Final):** [`final`](https://github.com/josh-354/itelec1-CampusBite/tree/final) — Complete System, QA Verification, and Final Documentation
