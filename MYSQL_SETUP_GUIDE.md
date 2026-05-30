# MySQL Setup Guide

## Issue Found
The application didn't have a `.env` configuration file. This caused the 500 error.

## Solution Applied
Created `.env` file configured for **MySQL** database (not SQLite).

---

## Configuration Details

**Database Type:** MySQL  
**Host:** 127.0.0.1 (localhost)  
**Port:** 3306 (default MySQL port)  
**Database Name:** laravel  
**Username:** root (default)  
**Password:** (empty - default)  

### If you need different credentials:
Edit the `.env` file in the project root and change these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

---

## Quick Start

### Option 1: Automatic Setup (Recommended)
Double-click this file:
```
SETUP_MYSQL.bat
```

This will automatically:
1. ✓ Generate application key
2. ✓ Clear all caches
3. ✓ Create database tables
4. ✓ Load sample data
5. ✓ Run tests to verify everything
6. ✓ Start the server

### Option 2: Manual Commands
Run these commands in Command Prompt in the project directory:

```batch
php artisan key:generate --force
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan migrate:fresh --seed --force
php artisan test
php artisan serve --port=8001
```

---

## Prerequisites

Make sure you have:

✓ **MySQL Server running** (XAMPP, MySQL Community Server, or MariaDB)
✓ **PHP 8.1+** installed
✓ **Composer** installed
✓ **Node.js** (optional, for front-end assets)

---

## Troubleshooting

### Error: "SQLSTATE[HY000] [2002] No connection could be made"
**Solution:** MySQL is not running
- Start MySQL from XAMPP Control Panel, or
- Start MySQL Service from Windows Services

### Error: "SQLSTATE[HY000] [1049] Unknown database 'laravel'"
**Solution:** Create the database first
```sql
CREATE DATABASE laravel;
```

### Error: "SQLSTATE[HY000] [1045] Access denied for user 'root'"
**Solution:** Update `.env` with correct credentials:
```env
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

---

## Testing the Setup

After setup, the app will:
- ✓ Have a clean database
- ✓ Load 40+ products
- ✓ Create 10+ test users
- ✓ Create 50+ sample orders
- ✓ Run 45 automated tests (should all pass)

---

## Login Credentials

After setup, login with:

**Email:** `demo@example.com`  
**Password:** `password`

Or create a new account via the Register page.

---

## Server Address

The application will be available at:
```
http://127.0.0.1:8001
```

To stop the server: Press `Ctrl+C` in the command window.

---

## Database Migrations

All tables are automatically created during setup:

- users
- products
- categories
- orders
- order_items
- reviews
- wishlists
- conversations
- cache
- sessions
- jobs
- failed_jobs

---

## Features Included

✓ E-Commerce Product Catalog  
✓ User Authentication (Login/Register)  
✓ Shopping Cart  
✓ Orders & Order History  
✓ Product Reviews  
✓ Wishlist  
✓ AI Chatbot (powered by Gemini)  
✓ Admin Dashboard  
✓ 45 Automated Tests  

---

## Questions or Issues?

If you encounter any problems:

1. Check the Laravel logs:
   ```
   storage/logs/laravel.log
   ```

2. Try the quick fix:
   ```
   FIX_500_ERROR.bat
   ```

3. Verify MySQL is running and accessible

4. Ensure all .env credentials are correct

---

**Status:** ✓ Application ready to run!
