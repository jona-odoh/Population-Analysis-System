# Population Analysis System (PHP & MySQL)

A clean, production-ready starter for managing and analyzing population data (regions, yearly totals, sex, and age groups), with CSV import/export, authentication, and charts.

## Features
- User auth (register/login) + simple role (admin flag)
- Manage Regions (CRUD)
- Manage Population records (CRUD)
- Import/Export CSV
- Dashboard & Reports with Chart.js
- Secure PDO, prepared statements, session-based auth
- Bootstrap 5 UI

## Quick Setup (XAMPP/LAMP)
1. Copy the folder `population_analysis` to your web root, e.g. `C:\xampp\htdocs\population_analysis`.
2. Create database:
   - Open phpMyAdmin → create database **population_analysis** (utf8mb4).
   - Import `sql/schema.sql`, then `sql/seed.sql`.
3. Configure app:
   - Edit `config.php` if needed (DB credentials, `APP_URL`).
4. Login:
   - Go to `http://localhost/population_analysis/auth/login.php`
   - Admin: **admin@example.com** / **password**
5. (Optional) Change admin password in the UI or directly in DB.

## CSV Import Format
Header must be:
```
region_code,year,total,male,female,age_0_14,age_15_64,age_65_plus
```
Example row:
```
N,2025,560000,280000,280000,168000,320000,72000
```

## Notes
- To make another user an admin: set `is_admin` to `1` in the `users` table.
- Regions can have a short `code` which is used by the importer.
- Unique constraint prevents duplicate `(region_id, year)` rows.
- All charts use CDN-delivered Chart.js.

## Project Structure
```
population_analysis/
  auth/                # login/register/logout
  includes/            # layout
  populations/         # CRUD + import/export
  regions/             # CRUD
  reports/             # charts & API
  api/                 # dashboard chart data
  assets/              # CSS/JS
  sql/                 # schema & seed
  index.php            # dashboard
  config.php, db.php, helpers.php, init.php
```
