# Cyber Cafe Management System (CCMS)

**Author:** [Your Name]  
**Project:** Cyber Cafe Management System — Admin & User portal for managing sessions, users, billing, and reporting.

## Overview
A PHP / MySQL based system for managing cyber café operations: user sessions, billing, computer inventory, admin dashboard and reports.

## Features
- User registration & session management
- Admin dashboard with user & computer management
- Billing & invoice generation
- Reports and usage logs
- Notification alerts

## Tech Stack
- Backend: PHP (procedural with mysqli)
- Database: MySQL (ccmsdb)
- Frontend: HTML / CSS / JS / Bootstrap (vendors included)
- Assets: `ccms/assets/` (CSS/JS/images)

## Pre-requisites
- PHP 7.4+ (recommended 8.0+)
- MySQL / MariaDB
- Apache or Nginx with PHP-FPM
- Composer (if you add libraries)
- HTTPS recommended for production

## Installation (local / testing)
1. Copy the project folder to your webroot (e.g., `htdocs/ccms`).
2. Create a database:
   - Import SQL dump: `SQL File/ccmsdb.sql`
   - Example: `mysql -u root -p ccmsdb < "SQL File/ccmsdb.sql"`
3. Create `config.php` from `config.example.php` and set DB credentials.
4. Ensure `config.php` is **NOT** in source control.
5. Set folder permissions for `uploads/` or any writeable folders if needed.
6. Access the site: `http://localhost/ccms/ccms/` or your configured URL.

## Default credentials (example)
- Admin: `admin@example.com` / `password`  
> **After first login, change the password.** (Only include real defaults if they exist; otherwise create an admin via SQL and document it.)

## Security notes (must read)
- This project previously used `md5()` for password hashing. The codebase includes legacy md5 calls — these have been flagged and should be replaced with `password_hash()` / `password_verify()`.
- Do not enable `display_errors` in production.
- Use HTTPS in production and secure session cookie flags.

## How to contribute / test
1. Run the SQL import and create test users.
2. Review `ccms/` folder for specific modules.
3. Run through the flows: register -> start session -> billing -> logout.

## Contact
Author: [ALPHONSE NICCORI] — [alphonse niccori]

