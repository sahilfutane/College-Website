@echo off
echo Starting XAMPP services...
echo.

REM Start Apache and MySQL
echo Starting Apache...
start /B "C:\xampp\xampp_start.exe" apache
timeout /t 3 /nobreak >nul

echo Starting MySQL...
start /B "C:\xampp\xampp_start.exe" mysql
timeout /t 3 /nobreak >nul

echo.
echo Opening manage homepage content page...
echo.
echo If the page shows PHP code instead of the interface:
echo 1. Make sure XAMPP Control Panel shows Apache and MySQL as "Running" (green)
echo 2. Try accessing: http://localhost/college%%20website/manage-homepage-content.php
echo 3. Make sure you're logged in as admin first
echo.

REM Open the page in default browser
start http://localhost/college%%20website/manage-homepage-content.php

echo.
echo If you see PHP code displayed, please:
echo 1. Check XAMPP Control Panel
echo 2. Ensure Apache is running
echo 3. Try accessing the admin login first: http://localhost/college%%20website/admin-login.php
echo.
pause
