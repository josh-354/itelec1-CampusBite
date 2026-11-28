# CampusBite — QA Test Cases & Verification (Milestone 6)

**Tester / QA Lead:** Mier Tano  
**Application:** CampusBite — UCLM Canteen Pre-order Web System  
**Test Suite Date:** November 28, 2026  
**Environment:** PHP 8.5.12, MariaDB 10.11.16, Laravel 13.44.1  

---

## Comprehensive Test Execution Matrix (10 Test Cases)

| Test ID | Requirement | Test Case Description | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | **R3 (Public Pages)** | Public Home Page Loading | Navigate to `http://localhost:8000/` | HTTP 200 OK; Hero section, featured menu items, and canteen location cards rendered without errors. | Rendered hero banner, 4 featured silog items, and stall hours. | **PASS** |
| **TC-02** | **R3 (Public Pages)** | About Page Stall Information | Navigate to `http://localhost:8000/about` | HTTP 200 OK; Stall story for Kusina Ni Juan (Stall 3), canteen setup details, and UCLM map card visible. | Correctly displays stall background, location info, and mission. | **PASS** |
| **TC-03** | **R3 (Public Pages)** | Catalog Live Search & Category Filtering | Navigate to `/menu`, enter "Tapsilog" in search box, filter by "Breakfast" category | Only matching menu items displayed; category pills filter list smoothly without breaking pagination. | Filtered to 1 item (Tapsilog Special) matching search term and category. | **PASS** |
| **TC-04** | **R3 (Contact Form)** | Contact Form Server Validation | Navigate to `/contact`, click submit without filling in required fields | Form re-displays with HTTP 302; specific error messages appear for Name, Email, Subject, and Message. | Red error alert boxes appeared under all 4 required inputs. | **PASS** |
| **TC-05** | **R3 (Contact Form)** | Contact Form Message Persistence | Fill valid data: "Juan Dela Cruz", "juan@uclm.edu.ph", "Inquiry", message > 10 chars; Submit | Form submits, redirects to `/contact` with green success flash; new row in `contact_messages` table. | Green banner displayed; MySQL row verified with ID #1. | **PASS** |
| **TC-06** | **R4 (Order Validation)** | Pre-order Form Zero Quantity & Empty Input Rejection | Navigate to `/orders/new`, leave customer inputs empty and all quantities at 0; Click Submit | Validation halts submission; error alerts prompt user to provide customer info and select at least one meal. | Validation prevented submission; "You must select at least one meal" alert shown. | **PASS** |
| **TC-07** | **R4 (DB Transaction)** | Atomic Pre-order Creation with Reference Generation | Fill valid student details, select Tapsilog Special x2 + Tocilog x1; Click Confirm Pre-order | Atomic `DB::transaction()` inserts 1 `orders` row and 2 `order_items` rows; redirect to status page with green flash and reference `CB-YYYYMMDD-XXXXX`. | Transaction committed; order `CB-20261127-WN2BS` created; total ₱215.00 calculated accurately. | **PASS** |
| **TC-08** | **R5 (Admin CRUD)** | Admin Menu Catalog Create with Validation | Navigate to `/admin/menu/create`, submit valid meal: "Chicken Inasal Silog", ₱85.00, Meals | Item inserted into `menu_items` table; redirects to `/admin/menu` with green confirmation notification. | Menu item appeared on catalog table and public menu immediately. | **PASS** |
| **TC-09** | **R5 (Admin Status)** | Order Status Lifecycle Transition | Navigate to `/admin/orders`, select order, change status from `pending` to `preparing`, click Update | `orders.status` updated in DB; green notification confirms update; order track page reflects updated step. | Status transitioned to `preparing`; track progress bar advanced to step 2. | **PASS** |
| **TC-10** | **R6 (Web Service)** | Public JSON API Catalog Endpoint | Send `GET http://localhost:8000/api/catalog` in browser / Postman | HTTP 200 OK with `Content-Type: application/json`; returns nested categories with available menu items. | Valid JSON payload with stall name, campus, total items, and categories array. | **PASS** |

---

## Automated Feature Test Suite
Automated testing is maintained in `tests/Feature/CampusBiteSystemTest.php` covering controller routing, database assertions, validation errors, and JSON response structure.
