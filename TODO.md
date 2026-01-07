# College Website Project Setup To-Do List

This to-do list provides step-by-step instructions for your friend to set up and run the college website project using XAMPP and MySQL. The project uses a database named 'college_portal' with various tables for managing students, faculty, events, marks, etc.

## Prerequisites
- [ ] Download and install XAMPP from the official website (https://www.apachefriends.org/index.html). Choose the version compatible with your operating system (e.g., XAMPP for Windows).

## Setup Steps
- [ ] Install XAMPP by running the installer and following the on-screen instructions. Choose the default installation directory (usually C:\xampp on Windows).
- [ ] After installation, open the XAMPP Control Panel.
- [ ] Start the Apache web server by clicking the "Start" button next to "Apache".
- [ ] Start the MySQL database server by clicking the "Start" button next to "MySQL". Note: The project uses MySQL on port 3308, so ensure XAMPP is configured for this port if needed (default is 3306, but the code specifies 3308).
- [ ] Open phpMyAdmin by clicking the "Admin" button next to "MySQL" in the XAMPP Control Panel, or navigate to http://localhost/phpmyadmin in your web browser.
- [ ] In phpMyAdmin, create a new database named 'college_portal'. Use the default collation (utf8mb4_general_ci) to handle special characters.
- [ ] Run the SQL setup scripts to create the necessary tables. You can do this by importing the following files in phpMyAdmin (under the 'college_portal' database > Import tab):
  - setup-database.php (if it's a PHP script, run it via browser at http://localhost/college website/setup-database.php after placing the folder)
  - setup-events-system.sql
  - setup-marks-system.sql
  - setup-student-login.sql
  - setup-homepage-content.sql
  - setup-event-verification.sql
  - And any other .sql files in the project folder (e.g., add-faculty.php, add-student.php, etc., if they contain SQL).
  - Note: Some scripts like setup-complete-marks-system.sql, science-students-complete.sql, etc., may need to be run in order.
- [ ] Copy the entire project folder ("college website") into the XAMPP htdocs directory (usually C:\xampp\htdocs\ on Windows). The project should be accessible at http://localhost/college website/.
- [ ] Ensure the database connection is working by accessing http://localhost/college website/db.php in your browser (it should not show any connection errors).

## Accessing the Website
- [ ] Open your web browser and go to http://localhost/college website/index.html to view the homepage.
- [ ] For admin login: Use the admin-dashboard.php page. Default credentials may be set in the SQL scripts (check setup-database.php or related files).
- [ ] For faculty login: Use faculty-login.php. Credentials are likely stored in the database tables created by the SQL scripts.
- [ ] For student login: Use student-login.php. Student data is populated via scripts like science-students-complete.sql.
- [ ] Test key functionalities: Student dashboard, faculty dashboard, event management, marks system, etc.

## Additional Notes
- If you encounter port conflicts (e.g., MySQL not starting), change the MySQL port in XAMPP config to 3308 as specified in db.php.
- Ensure all PHP files have execute permissions if on a non-Windows system.
- If any SQL scripts fail, check for dependencies (e.g., run setup-database.php first).
- For troubleshooting, refer to the debug files like debug-api.php, debug-events.php, etc.
- After setup, you can stop Apache and MySQL from the XAMPP Control Panel when not in use.

## Post-Setup Tasks
- [ ] Verify the styling and layout after changes (from previous TODO).
- [ ] Test all pages and functionalities thoroughly.
- [ ] Customize content as needed (e.g., update images, text in HTML files).
