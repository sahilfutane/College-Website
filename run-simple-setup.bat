@echo off
echo Setting up homepage content management system...
echo.

REM Run the SQL setup
echo Running SQL setup...
mysql -u root -p < setup-homepage-content-simple.sql

if errorlevel 1 (
    echo Error: Failed to run SQL setup. Please check your MySQL credentials.
    pause
    exit /b 1
)

echo.
echo Setup completed! Now test the system:
echo 1. Go to: test-homepage-content.php
echo 2. Then go to: manage-homepage-content.php
echo.
pause
