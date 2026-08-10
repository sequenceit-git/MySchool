# MySchool – Complete Setup & Documentation

**MySchool** is a premium, modern, and highly modular web-based Educational ERP designed for academic institutions to manage students, academic planning, schedules, exams, attendance, financial records, library books, and internal notifications from a unified administrative dashboard.

> **Project:** MySchool (Enterprise Resource Planning for Educational Institutions)  
> **Version:** 1.1.0  
> **Theme:** Lumina Academic (Sophisticated Forest Green & Ambient Slate)  
> **Stack:** PHP 8.2+, MySQL, Bootstrap 5.3, Chart.js, Bootstrap Icons  

---

## 📖 Table of Contents

1. [Project Overview](#1-project-overview)
2. [Technology Stack](#2-technology-stack)
3. [Setup & Installation](#3-setup--installation)
   - [Local Development (XAMPP / PHP CLI)](#option-a-%E2%85%B0-local-development-xampp--php-cli)
   - [Docker Deployment (Recommended)](#option-b-%E2%85%B1-docker-deployment-recommended)
4. [Customization & Environment Variables](#4-customization--environment-variables)
5. [Lumina Academic Design System](#5-lumina-academic-design-system)
6. [Directory Structure](#6-directory-structure)
7. [Module Details & Access Levels](#7-module-details--access-levels)
8. [Security Implementation](#8-security-implementation)
9. [Database Truncation & Mock Data](#9-database-truncation--mock-data)

---

## 1. Project Overview

MySchool provides administrative departments and faculty with high-density, legible, and clear workspaces to manage day-to-day institution operations.

**Core Highlights:**
- **Student Directory & Profiles (SIM)**: Full enrollment details, personal information, parent directory, and academic status.
- **Academic Programs & Course Mappings**: Define programs (e.g. B.Tech), manage batches, allocate subjects, and assign schedules.
- **Faculty & HR**: Dynamic hiring categories, designations, and payroll/workload allocation.
- **Timetable & Scheduling**: Fully responsive course timetable with automatic color-coding of class subjects.
- **Fees & Financials**: Record transaction history and generate printable receipts.
- **Library Management**: Dynamic book cataloging, tracking book status (active, damaged, lost).
- **Audit Logs**: Automatic tracking of administrative edits and system logins.

---

## 2. Technology Stack

| Layer | Technology | Description |
|---|---|---|
| **Backend** | PHP 8.2+ | Procedural structure with secure PDO abstractions. |
| **Database** | MySQL 8.0+ | Database engine, fully prepared statements. |
| **Frontend UI** | Bootstrap 5.3 + Custom CSS | Mobile-responsive fluid layout with Lumina Academic styling. |
| **Charts** | Chart.js | Real-time analytics, line trends, and demographic distribution. |
| **Icons & Fonts** | Bootstrap Icons, Inter | Sleek vector iconography and legible geometric typeface. |
| **Containerization** | Docker, Docker Compose | Self-contained, multi-container architecture. |

---

## 3. Setup & Installation

### Option A Ⅰ — Local Development (XAMPP / PHP CLI)

1. **Import Database**:
   - Open `phpMyAdmin` (typically `http://localhost/phpmyadmin`).
   - Create a database named `college_db` (collation: `utf8mb4_general_ci`).
   - Click the **Import** tab, select `resources/college_db.sql` from this repository, and click **Import**.
2. **Environment File**:
   - Copy `.env.example` to `.env`.
   - Update database credentials (local root user usually has an empty password):
     ```env
     DB_HOST=localhost
     DB_USER=root
     DB_PASS=
     DB_NAME=college_db
     BASE_URL=http://localhost:8080
     ```
3. **Run Application**:
   - Serve using standard PHP CLI from the project root:
     ```bash
     php -S localhost:8080
     ```
   - Open `http://localhost:8080` in your web browser.

### Option B Ⅱ — Docker Deployment (Recommended)

1. **Environment File**:
   - Copy `.env.example` to `.env`. You don't need to change `DB_HOST=localhost` here; the docker-compose orchestrator will override it automatically inside the container.
2. **Run Containers**:
   - Build and start the services:
     ```bash
     docker-compose up --build -d
     ```
   - Open `http://localhost:8080` in your browser.
   - *Note:* The database container is self-initializing. It automatically imports the seed data from `resources/college_db.sql` on the first boot.

### Default Login Credentials

* **System Administrator**:
  - **Email**: `abc@domain.com`
  - **Password**: `123456`
* **Faculty Member**:
  - **Email**: `abcf@domain.com`
  - **Password**: `123456`

---

## 4. Customization & Environment Variables

MySchool supports seamless local-to-docker switching using a smart environment loader (`config/config.php`). If environment variables (like `DB_HOST=db`) are injected by Docker Compose, they automatically take precedence over the local values defined in your `.env` file.

* **Production URL**: When deploying, update `BASE_URL` in `.env` (or override it in the container config) to your server's domain name (e.g., `https://myschool.domain.com`) so that resource paths load correctly.
* **Government Issued IDs**: The application uses generalized `Gov. Issued ID` (formerly Aadhaar No.) labels globally to accommodate international compliance and multiple ID formats.

---

## 5. Lumina Professional Design System

MySchool is designed around the **Lumina Professional** color profile and typography (`DESIGN (1).md`) for high-growth clarity and modern enterprise polish:

* **Primary Accents**: Vibrant Corporate Blue (`#004AC6` / `#2563EB`) used for topbars, headers, active states, and primary action buttons.
* **Secondary & Tertiary**: Indigo (`#4648D4`) and Purple (`#6A1EDB`) for multi-category metrics and accents.
* **Dark High-Contrast Sidebar**: Deep Navy (`#07132B`) for clean visual hierarchy and distraction-free navigation.
* **Soft-Chroma Statuses**: KPI cards utilize soft pastel chroma fills (8% opacity) with high-contrast text to remain visually quiet even with high information density:
  - Students / Primary: Blue tint (`rgba(0,74,198,0.08)`)
  - Alerts / Error: Red tint (`rgba(186,26,26,0.08)`)
  - Secondary: Indigo tint (`rgba(70,72,212,0.08)`)
  - Slate: Cool neutral tint (`rgba(25,28,30,0.08)`)
* **Typography**: Geometric modern **Manrope** font family across all headlines, tables, badges, and labels.
* **ID Badges**: Admission codes and roll numbers are rendered as clean, custom navy blue inline badges (`#004AC6`) on soft-blue backgrounds to stand out cleanly from tabular data.

---

## 6. Directory Structure

```text
MySchool/
├── config/config.php               # Core database, environment loading, session initialization
├── controller/
│   ├── AuthController.php          # Login, logout routing & SMTP email notifications
│   └── StaffController.php         # Staff activity & salary disbursements handlers
├── assets/
│   ├── css/custom.css              # Lumina Professional stylesheet design system
│   └── js/custom.js                # UI layout controllers, flash indicators, confirm prompts
├── view/
│   ├── landing.php                 # Dynamic custom login page
│   ├── layout/header.php           # App navbar & drop-downs (includes SVG branding)
│   ├── layout/sidebar.php          # Multi-level administrative sidebar
│   ├── layout/footer.php           # Scripts & footer declarations
│   ├── dashboard/index.php         # Overview panel with Chart.js configurations
│   ├── analytics/index.php         # Revenue, registration and student statistics
│   ├── scheduling/index.php        # timetable manager & scheduling grid
│   ├── students/                   # SIM CRUD operations (Index, Add, Edit, View)
│   ├── faculty/                    # Staff HR CRUD operations (Index, Add, Edit, View)
│   ├── (Other modular directories: fees, library, parent-portal, etc.)
├── resources/
│   └── college_db.sql              # Target database schema & initial seed data
├── Dockerfile                      # Web service image configuration
├── docker-compose.yml              # Container orchestration setup
├── custom-php.ini                  # PHP server configurations
├── index.php                       # Application router & RBAC gatekeeper
└── README.md                       # This file
```

---

## 7. Module Details & Access Levels

The platform enforces Role-Based Access Control (RBAC) at both the sidebar layout layer and the router gatekeeper (`index.php`):

* **Administrator**: Full system privileges, including multi-campus structures, system settings, staff hiring, leave balances, and database audit logs.
* **Faculty**: Access to academic courses, batch configurations, timetable class schedules, student attendance, and examination entries.
* **Student**: View-only access to their own attendance history, examination marks, registered courses, and personal profile options.

---

## 8. Security Implementation

* **SQL Injection Shield**: 100% prepared statement executions using PDO `prepare()` and `execute()`.
* **XSS Defense**: Strict wrapper escaping with `htmlspecialchars()` on all dynamic outputs.
* **Session Integrity**: Secure session validations. Invalid session lookups automatically clear cookies and redirect back to the home page.
* **Cryptographic Hashes**: System passwords hashed securely using Bcrypt `password_hash()`.

---

## 9. Database Truncation & Mock Data

For testing, you can truncate all tables in `college_db` without breaking relational constraints by executing:

```sql
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE users;
TRUNCATE TABLE system_settings;
TRUNCATE TABLE institute_types;
TRUNCATE TABLE institutes;
TRUNCATE TABLE departments;
TRUNCATE TABLE branches;
TRUNCATE TABLE academic_programs;
TRUNCATE TABLE academic_batches;
TRUNCATE TABLE subjects;
TRUNCATE TABLE course_mappings;
TRUNCATE TABLE class_schedules;
TRUNCATE TABLE staff_categories;
TRUNCATE TABLE staff_designations;
TRUNCATE TABLE staff;
TRUNCATE TABLE staff_subject_allocations;
TRUNCATE TABLE staff_leave_balance;
TRUNCATE TABLE students;
TRUNCATE TABLE attendance;
TRUNCATE TABLE student_attendance_summary;
TRUNCATE TABLE examinations;
TRUNCATE TABLE student_grades;
TRUNCATE TABLE fee_transactions;
TRUNCATE TABLE communications;
TRUNCATE TABLE library_books;
SET FOREIGN_KEY_CHECKS = 1;
```

### Prompt for Generating Mock Data
To populate the database with randomized realistic records after truncation, paste this prompt into a generative AI (e.g. DeepSeek or ChatGPT):

> "Generate complete MySQL `INSERT INTO` queries (using bulk inserts) to populate my Student ERP database. Maintain strict relational reference integrity (match child records to parent IDs) and respect all ENUM definitions.
> 
> 1. `users`: Create 1 admin, 4 faculty, and 12 students. Use valid Bcrypt hashed passwords.
> 2. `institutes`, `institute_types`: Create 1 college institute.
> 3. `departments`, `branches`: Map 3 academic branches (e.g. CST, ECE) to the institute.
> 4. `academic_programs`, `academic_batches`: Setup programs (e.g. B.Tech CST) and link active batches.
> 5. `subjects`, `course_mappings`: Map 12 subjects (core, lab, elective) to programs and assign them to faculty.
> 6. `class_schedules`: Schedule classes across Monday–Friday referencing correct batch and room IDs.
> 7. `staff_categories`, `staff_designations`: Add standard 'Teaching' category.
> 8. `staff`: Insert details for the 4 faculty members.
> 9. `students`: Add details for the 12 students linked to correct batches and users.
> 10. `attendance`, `examinations`, `student_grades`: Insert random attendance logs, examinations, and student marks matching the active subjects.
> 11. `fee_transactions`: Add tuition transactions (paid, pending) mapped to students.
> 12. `library_books`, `communications`: Add 6 books and some announcement alerts.
> 
> Return ONLY executable, constraint-safe SQL statements."

---
*Developed proudly for modern educational institutions.*
