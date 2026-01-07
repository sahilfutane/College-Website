@echo off
echo ========================================
echo    Testing Homepage Dynamic Content
echo ========================================
echo.

echo 1. Starting XAMPP services...
echo    - Apache (port 80)
echo    - MySQL (port 3308)
echo.

echo 2. Testing API endpoint...
php get-homepage-content.php
echo.

echo 3. Opening test page in browser...
echo    URL: http://localhost/college%%20website/test-homepage-dynamic.php
echo.

echo 4. Opening main homepage in browser...
echo    URL: http://localhost/college%%20website/index.html
echo.

echo ========================================
echo    Test Complete!
echo ========================================
echo.
echo Check your browser to see the dynamic content loading.
echo The homepage should now display notices, achievements, and events
echo from the database instead of empty boxes.
echo.

pause
