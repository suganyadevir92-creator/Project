# Insurance Management System (PHP + MySQL)

## Prerequisites
- PHP 8.1+
- MySQL or MariaDB

## Setup
1. Copy `.env.example` to `.env` and update values
2. Create database and user:
```sql
CREATE DATABASE insurance_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'insurance_user'@'%' IDENTIFIED BY 'change_me';
GRANT ALL PRIVILEGES ON insurance_db.* TO 'insurance_user'@'%';
FLUSH PRIVILEGES;
```
3. Import schema and seed:
```bash
mysql -h 127.0.0.1 -u insurance_user -p insurance_db < db/schema.sql
mysql -h 127.0.0.1 -u insurance_user -p insurance_db < db/seed.sql
```
4. Serve the app from `public/` (Apache or PHP built-in)
```bash
php -S 0.0.0.0:8080 -t public
```
5. Login with admin user: `admin@example.com` / `admin123`

## Features
- Auth (session-based)
- Customers CRUD
- Policies, Claims, Payments (scaffolding placeholders)

## Notes
- This is a minimal starter to extend.