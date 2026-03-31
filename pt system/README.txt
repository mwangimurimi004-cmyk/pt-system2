================================================================================
SYSTEM FOR IMPROVING PARENT-TEACHER COMMUNICATION IN SCHOOLS
A Case Study of NIBS Technical College
================================================================================

INSTALLATION GUIDE
================================================================================

REQUIREMENTS:
- PHP 7.4 or higher (with PDO MySQL extension)
- MySQL 5.7 or higher
- Web server (Apache, Nginx, or XAMPP/WAMP)

--------------------------------------------------------------------------------
STEP 1: DATABASE SETUP
--------------------------------------------------------------------------------

1. Create MySQL database and user (if needed):
   - Login to MySQL: mysql -u root -p
   - CREATE DATABASE nibs_pt_system;
   - CREATE USER 'nibs_user'@'localhost' IDENTIFIED BY 'your_password';
   - GRANT ALL ON nibs_pt_system.* TO 'nibs_user'@'localhost';
   - FLUSH PRIVILEGES;

2. Import the database schema:
   mysql -u root -p nibs_pt_system < database/schema.sql

   OR using phpMyAdmin:
   - Select nibs_pt_system database
   - Import database/schema.sql

3. Import sample data:
   mysql -u root -p nibs_pt_system < database/seed_data.sql

--------------------------------------------------------------------------------
STEP 2: CONFIGURE APPLICATION
--------------------------------------------------------------------------------

1. Edit config/db_connect.php and set your database credentials:
   - DB_HOST: usually 'localhost'
   - DB_NAME: nibs_pt_system
   - DB_USER: your MySQL username
   - DB_PASS: your MySQL password

--------------------------------------------------------------------------------
STEP 3: RUN SETUP (Optional - for custom test passwords)
--------------------------------------------------------------------------------

1. Open in browser: http://localhost/pt system/setup_install.php
2. This sets passwords to: admin123, teacher123, parent123
3. DELETE setup_install.php after running (for security)

--------------------------------------------------------------------------------
STEP 4: ACCESS THE APPLICATION
--------------------------------------------------------------------------------

1. Place the "pt system" folder in your web server document root:
   - XAMPP: C:\xampp\htdocs\pt system
   - WAMP: C:\wamp64\www\pt system
   - Or use the full path: C:\Users\Admin\OneDrive\Desktop\pt system

2. Start your web server and MySQL

3. Open in browser:
   http://localhost/pt system/
   (Adjust URL if your folder has a different name or path)

--------------------------------------------------------------------------------
TEST CREDENTIALS
--------------------------------------------------------------------------------

After importing seed_data.sql (default password: "password"):
- Admin:   admin@nibs.edu / password
- Teacher: teacher@nibs.edu / password
- Parent:  parent@nibs.edu / password

After running setup_install.php:
- Admin:   admin@nibs.edu / admin123
- Teacher: teacher@nibs.edu / teacher123
- Parent:  parent@nibs.edu / parent123

--------------------------------------------------------------------------------
FOLDER STRUCTURE
--------------------------------------------------------------------------------

pt system/
  config/         - Database connection, app config
  includes/       - Header, footer, auth
  teacher/        - Teacher dashboard and features
  parent/         - Parent dashboard and features
  admin/          - Admin dashboard and features
  assets/         - CSS, JavaScript
  database/       - SQL schema and seed
  index.php       - Landing page
  login.php       - Login
  logout.php      - Logout
  register.php    - Registration info
  README.txt      - This file

--------------------------------------------------------------------------------
SECURITY NOTES
--------------------------------------------------------------------------------

- Change default passwords in production
- Delete setup_install.php after installation
- Ensure PHP session security (secure cookies in production)
- Use HTTPS in production
- Regularly backup the database

--------------------------------------------------------------------------------
TROUBLESHOOTING
--------------------------------------------------------------------------------

"Database connection failed":
- Verify MySQL is running
- Check config/db_connect.php credentials
- Ensure database nibs_pt_system exists

"Page not found" or 404:
- Verify folder is in web server document root
- Check URL path (e.g., /pt system/ or /pt%20system/)

Blank page:
- Enable PHP error display: display_errors=1 in php.ini
- Check PHP error log

--------------------------------------------------------------------------------
TECHNOLOGY STACK
--------------------------------------------------------------------------------

Frontend: HTML5, CSS3, Vanilla JavaScript (no frameworks)
Backend:  PHP (procedural), MySQL
Charts:   Chart.js (CDN)

--------------------------------------------------------------------------------
(c) NIBS Technical College - Parent-Teacher Communication System
================================================================================
