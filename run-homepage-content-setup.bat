@echo off
echo Setting up homepage content management system...
echo.

REM Check if MySQL is running
netstat -an | find "3308" >nul
if errorlevel 1 (
    echo Error: MySQL is not running. Please start XAMPP MySQL service first.
    pause
    exit /b 1
)

REM Run the SQL setup
echo Running SQL setup...
mysql -u root -p < setup-homepage-content.sql

if errorlevel 1 (
    echo Error: Failed to run SQL setup. Please check your MySQL credentials.
    pause
    exit /b 1
)

echo.
echo Homepage content management system setup completed successfully!
echo.
echo You can now:
echo 1. Access the admin dashboard at: admin-dashboard.php
echo 2. Click on "Manage Homepage Content" to manage notices, achievements, and events
echo 3. The homepage will automatically load content from the database
echo.
pause
