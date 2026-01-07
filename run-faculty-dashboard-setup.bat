@echo off
echo Setting up Faculty Dashboard Database...
echo.

echo Running setup-student-login.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -p college_portal < "c:\xampp\htdocs\college website\setup-student-login.sql"
echo.

echo Running setup-marks-system.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -p college_portal < "c:\xampp\htdocs\college website\setup-marks-system.sql"
echo.

echo Running setup-events-system.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -p college_portal < "c:\xampp\htdocs\college website\setup-events-system.sql"
echo.

echo Running setup-complete-marks-system.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -p college_portal < "c:\xampp\htdocs\college website\setup-complete-marks-system.sql"
echo.

echo Running science-students-complete.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -p college_portal < "c:\xampp\htdocs\college website\science-students-complete.sql"
echo.

echo Faculty Dashboard setup complete!
echo.
pause
