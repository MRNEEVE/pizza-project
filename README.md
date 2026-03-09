# Pizza Delivery Website Setup Guide

## 1. Environment Setup
You need a local server environment like XAMPP, WAMP, or MAMP to run this PHP/MySQL application.

## 2. Database Setup
1. Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
2. Create a new database named `pizza_db` (if not using the SQL script to create it automatically).
3. Import the `database.sql` file located in the project root.
   - Go to "Import" tab.
   - Choose `database.sql`.
   - Click "Go".

## 3. Configuration
1. Open `config/db.php`.
2. Check the database credentials. Default is:
   - Host: `127.0.0.1`
   - User: `root`
   - Password: `` (empty)
   - Database: `pizza_db`
   - Modify these if your local setup is different.

## 4. Admin Access
- URL: `http://localhost/pizza/admin/`
- Email: `admin@example.com`
- Password: `password`

## 5. Usage
### Option A: Using the included launcher (Recommended)
1. Double-click `run_server.bat`.
2. The site will open at `http://localhost:8000`.

### Option B: Using XAMPP Apache
1. Move the `pizza` folder to `C:\xampp\htdocs\`.
2. Start Apache in XAMPP Control Panel.
3. Visit `http://localhost/pizza/`.
