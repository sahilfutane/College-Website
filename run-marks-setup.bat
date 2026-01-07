@echo off
echo Running marks system setup...
cd "c:/xampp/htdocs/college website"
mysql -u root -p -P 3308 college_portal < setup-marks-system.sql
echo Marks system setup completed!
pause
