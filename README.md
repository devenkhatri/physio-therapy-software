# PhysioCare — Physiotherapy & Rehabilitation Center Management Software

[![Laravel 11](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%7C%208.3-777BB4?style=flat&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat&logo=mysql)](https://mysql.com)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker)](docker-compose.yml)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-v3.x-38B2AC?style=flat&logo=tailwind-css)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A clinical and financial management software designed specifically for physiotherapy centers, orthopedic rehabilitation clinics, and mobile domiciliary home-care providers. 

Built with **Laravel 11**, **MySQL**, and styled with a **Sage Green & Warm Ivory** medical palette.

---

## Key Clinical & Operational Features

### 1. Domiciliary Home Visit & In-Clinic Appointment Dispatch
* **Clinic Appointments**: Token number generation, check-in queuing, and doctor assignment.
* **Domiciliary Home Service**: Home visit scheduling with address landmarks, travel distance calculation ($km$), automatic travel allowance / conveyance fees, and round-trip travel buffers to avoid scheduling overlaps.

### 2. Dual Billing Engine (Pay-Per-Session & Prepaid Packages)
* **Option A: Pay-Per-Session (Pay-As-You-Go)**
  * Itemized single-visit billing: Consultation / Therapy fee + Travel conveyance + Clinical consumables (K-Tape, dry needles, electrodes).
  * Instant tax invoice & official payment receipt generation (Cash, UPI QR, Card POS, Bank Transfer).
* **Option B: Multi-Session Therapy Packages & Visual Attendance Punch Card**
  * Sell 10-session or 20-session bundles (e.g., 10 Sessions @ ₹5,000) with package discounts.
  * **Interactive 10-Session Punch Card** on patient EMR profile showing completed visits (`#1 ✓ Done`), upcoming sessions (`#2 ★ Next`), and remaining quota.
  * **1-Click Attendance Punch**: Auto-deducts 1 session quota when patient arrives; logs clinical details without requiring new fee collection.
  * Automatic package expiration when all sessions are completed.

### 3. Comprehensive Electronic Medical Records (EMR)
* Detailed patient profiling with auto-generated Unique IDs (`PHY-YYYY-XXXX`).
* Chief complaints, medical/surgical history, red flags, allergies, and emergency contacts.
* **VAS Pain Scale (0–10)** tracking across every session to visualize patient recovery velocity over time.
* Modality tracking: IFT, Ultrasound 1MHz/3MHz, TENS, Dry Needling, Joint Mobilization, Traction, Cryo/Thermotherapy, Cupping, and Gait Training.

### 4. Role-Based Access Control (RBAC)
Tailored navigation menus and workspace dashboards for each staff persona:
* **Clinic Director / Admin (`admin`)**:
  * Full clinic oversight: Total invoiced revenue, Cash/UPI collections register, pay-per-session vs package earnings, unpaid balance alerts, and therapist workload.
* **Physiotherapist / Doctor (`therapist`)**:
  * Clinical workspace: My daily schedule, in-clinic vs home patients, modality logging, VAS pain tracker, and exercise prescription. *Financial metrics and billing registers are automatically hidden.*
* **Front Desk / Receptionist (`receptionist`)**:
  * Operational desk: Patient onboarding, appointment booking, desk fee collections, invoice receipts, and package sales.

### 5. Exercise Prescription Library & Home Care Programs
* Searchable exercise bank filtered by anatomical region (Cervical, Lumbar, Knee, Shoulder, Ankle).
* Standardized instructions, target repetitions $\times$ sets, hold times (seconds), and precautions.
* 1-click prescription to the patient's digital home regimen.

### 6. Calming Sage Green & Ivory Aesthetic
* Interface designed using a healthcare-aligned palette:
  * **Background**: Warm Ivory (`#FAF7F2`)
  * **Cards & Surfaces**: Soft Ivory (`#FDFCF9`) with warm borders (`#E6DFD3`)
  * **Primary Accents**: Sage Green (`#4D6D4A` / `#3C5539`)

---

## Demo Accounts & Default Roles

The database seeder includes 3 ready-to-test accounts:

| Role | Name | Email | Password | Access Scope |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Dr. Sanjeev Roy (Director) | `admin@physio.local` | `admin123` | Complete clinic, financial & operational oversight |
| **Therapist** | Dr. Rajesh Sharma (Doctor) | `rajesh.physio@physio.local` | `password` | Clinical EMR, schedule, sessions & exercises |
| **Receptionist**| Kavita Das (Front Desk) | `reception@physio.local` | `password` | Patient registration, appointments & fee billing |

---

## Installation & Setup Guide

### Option A: Docker Setup & Quickstart (Recommended)

Running with Docker Compose is the easiest way to spin up the complete environment (PHP 8.3-FPM, Nginx, and MySQL 8.0) without needing local PHP, Composer, Node, or MySQL installations.

#### 1. Prerequisites
* **Docker Desktop** installed and running on your machine.

#### 2. Clone the Repository
```bash
git clone https://github.com/webotapp-academy/physio-therapy-software.git physio
cd physio
```

#### 3. Configure Environment
Copy the pre-configured Docker environment template:
```bash
cp .env.docker.example .env
```

#### 4. Build and Launch Containers
```bash
docker compose up -d --build
```
This builds the application image (including compiling Vite frontend assets), launches PHP-FPM, starts Nginx, and spins up the MySQL container with automatic health checking.

#### 5. Initialize Application & Seed Sample Data
Once the containers are running:
```bash
# Generate encryption key
docker compose exec app php artisan key:generate

# Run database migrations and seed default users, packages, services & exercises
docker compose exec app php artisan migrate --seed
```

#### 6. Access the Application
Open your browser at:
```
http://localhost:8000
```
Log in using any of the [Demo Accounts](#demo-accounts--default-roles) (e.g., `admin@physio.local` / `admin123`).

#### Useful Docker Commands
* **View Container Logs**:
  ```bash
  docker compose logs -f
  ```
* **Run Tests inside Docker**:
  ```bash
  docker compose exec app php artisan test
  ```
* **Access Application Shell**:
  ```bash
  docker compose exec app sh
  ```
* **Stop Containers**:
  ```bash
  docker compose down
  ```
  *(To remove database volumes as well, append `-v`: `docker compose down -v`)*

---

### Option B: Manual Local Setup (XAMPP / Native)

#### Prerequisites
* **PHP**: `>= 8.2` (tested with PHP 8.2 and 8.3)
* **MySQL**: `>= 8.0` (or MariaDB in XAMPP)
* **Composer**: `>= 2.x`
* **Node.js**: `>= 20.x` & **npm**
* **Apache / Nginx** (e.g. XAMPP on port 80)

#### 1. Clone the Repository
```bash
git clone https://github.com/webotapp-academy/physio-therapy-software.git physio
cd physio
```

#### 2. Install Dependencies & Build Frontend
```bash
composer install
npm install
npm run build
```

#### 3. Environment Configuration
Copy `.env.example` to `.env` and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

Configure your MySQL database settings in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=physio
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Run Migrations & Seed Sample Data
Execute the database migrations and seed default services, packages, demo users, exercises, and sample patients:
```bash
php artisan migrate --seed
```

#### 5. Storage Directory Permissions
Ensure Laravel storage and cache directories are writable by the web server:
```bash
chmod -R 775 storage bootstrap/cache
```

#### 6. Run the Application
* **Under XAMPP / Apache**: Place the folder in your `htdocs/physio` and browse to:
  ```
  http://localhost/physio/public/
  ```
* **Or via Artisan Built-in Server**:
  ```bash
  php artisan serve
  ```
  Access at `http://127.0.0.1:8000`.

---

### Option C: Deploying on Vercel (Container Runtime)

This repository includes [`Dockerfile.vercel`](Dockerfile.vercel) at the project root so Vercel builds and runs the application on its **Container Runtime** (Nginx + PHP 8.3-FPM) instead of framework auto-detection.

#### 1. Import Project on Vercel
1. Push your repository to GitHub/GitLab/Bitbucket and import it in the Vercel dashboard.
2. Leave **Root Directory** at `.` so Vercel detects `Dockerfile.vercel` automatically.

#### 2. Configure Environment Variables
In **Vercel Project Settings → Environment Variables**, configure:

| Variable | Recommended Value | Notes |
| :--- | :--- | :--- |
| `APP_KEY` | `base64:...` | **Required.** Generate one locally with `php artisan key:generate --show`. Without this, requests will fail with HTTP `500`. |
| `APP_ENV` | `production` | Sets Laravel runtime environment. |
| `APP_DEBUG` | `false` | Set to `true` temporarily only when troubleshooting. |
| `APP_URL` | `https://your-domain.vercel.app` | Your production or custom Vercel URL. |
| `LOG_CHANNEL` | `stderr` | Set by default in `Dockerfile.vercel` so Laravel exceptions appear in **Vercel Runtime Logs**. |
| `DB_CONNECTION` | `mysql` or `pgsql` | External managed database (e.g., MySQL, Neon/Postgres, Supabase). |
| `DB_HOST` | `<db-host>` | Database host (or use `DB_URL` instead of separate `DB_*` fields). |
| `DB_PORT` | `3306` / `5432` | `3306` for MySQL, `5432` for PostgreSQL. |
| `DB_DATABASE` | `<db-name>` | Target database name. |
| `DB_USERNAME` | `<db-user>` | Database username. |
| `DB_PASSWORD` | `<db-password>` | Database password. |
| `SESSION_DRIVER` | `database` | Uses the `sessions` table in your configured database (or set `cookie` for stateless sessions). |
| `CACHE_STORE` | `database` | Uses the `cache` table in your configured database. |
| `RUN_MIGRATIONS_ON_BOOT` | `true` | Optional (`true` by default). Automatically runs `migrate --force` and seeds demo users once if `users` is empty. |

> **Note on Ephemeral Storage:** Vercel containers do not have persistent local disks. Always attach an external MySQL or PostgreSQL database for persistent data (if `DB_CONNECTION` is omitted, it falls back to local SQLite inside the container, which resets on cold starts). Similarly, uploaded brand logos stored on local disk do not persist across container restarts unless backed by external object storage.

#### 3. Startup Behavior & Troubleshooting
On container boot, `Dockerfile.vercel` automatically:
* Configures Nginx to listen on Vercel's `$PORT` (default `80`) and forwards `X-Forwarded-Proto: https` to PHP-FPM.
* Sets `LOG_CHANNEL=stderr` and `catch_workers_output = yes` so PHP/Laravel errors stream directly to **Vercel → Logs (Runtime Logs)**.
* Runs `php artisan migrate --force` and seeds initial data (`php artisan db:seed --force`) only when the `users` table has `0` rows.

If you encounter a `500` error after deploying:
1. Check **Vercel → Logs → Runtime Logs** for the exact Laravel exception or `ERROR: APP_KEY is not set` message.
2. Confirm `APP_KEY` is set and valid (`base64:...`) and your database accepts connections from Vercel's IP/SSL configuration (for TLS MySQL/Postgres, set `MYSQL_ATTR_SSL_CA` or `DB_SSLMODE=require` as required by your provider).

---

## Running Automated Tests

The application includes a complete PHPUnit test suite covering authentication, patient creation, home-visit appointments, billing calculations, and role-based permissions:

```bash
php artisan test
# or
vendor/bin/phpunit
```

---

## Database Architecture Overview

```
users (role: admin, therapist, receptionist)
  ├── therapist_profiles (qualifications, home visit rates)
  │
patients (patient_uid: PHY-YYYY-XXXX, demographics, address, medical history)
  ├── appointments (service_location: clinic | home_visit, travel_distance_km, travel_charge)
  ├── treatment_plans (diagnosis, target goals, total planned sessions)
  ├── treatment_sessions (session_number, pain VAS, modalities_used, billing_type)
  ├── patient_packages (total_sessions, used_sessions, remaining_sessions, status)
  ├── invoices (billing_model: bill_per_session | package_upfront, subtotal, travel, total)
  │     └── payments (payment_method: upi | cash | card, transaction_reference)
  └── prescribed_exercises (exercise_id, sets, reps, hold_seconds, frequency)

services (consultation rates, home visit fee modifiers)
packages (prepaid multi-session bundles, e.g. 10 sessions @ ₹5,000)
exercises (exercise library, target body parts, instructions, precautions)
equipment (clinic equipment & portable home-visit kits)
```

---

## License

This project is open-source software licensed under the [MIT License](LICENSE).
