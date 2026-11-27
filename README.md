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

## 🗂️ Planned Database Architecture

1. **`categories`** – Food categories (Silog Meals, Value Meals, Merienda, Beverages).
2. **`menu_items`** – Catalog items with prices, descriptions, availability, and stall details (belongs to category).
3. **`orders`** – Pre-order records with student details, pickup time, total amount, status, and unique reference number.
4. **`order_items`** – Line items inside each order with quantity and subtotal (linked to orders and menu items).
5. **`contact_messages`** – Inquiries and feedback from students and staff.

---

## 🚀 Milestone Feature Mapping (R1 - R7)

- **R1 (Laravel & MySQL Setup):** Connected via `.env`, migrations with 1-to-many relationships, seeder with 10+ canteen items.
- **R2 (Blade Layout & Components):** Unified Blade layout with responsive header, navbar, and footer partials.
- **R3 (Public Pages):** Home, About, Catalog (Menu with search & filter), and Contact Us (validated form saved to DB).
- **R4 (Orders & DB Transaction):** Pre-order form processed inside `DB::transaction()` updating `orders` and `order_items` tables with reference code tracking.
- **R5 (Management Pages):** Admin dashboard under `/admin` with catalog CRUD and live order status management.
- **R6 (Web Service):** Public JSON API endpoint `/api/catalog` providing catalog data.
- **R7 (Sessions & Security):** Flash messages, cart/reference session handling, CSRF token protection, and environment variable isolation.

---

## 🏷️ Repository & Milestones

- **Repository:** [https://github.com/josh-354/itelec1-CampusBite](https://github.com/josh-354/itelec1-CampusBite)
- **Milestone 1 Tag:** `m1`
