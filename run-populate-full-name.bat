@echo off
echo Running Full Name Population Script...
echo.

REM Check if MySQL is in PATH, otherwise use full path
where mysql >nul 2>nul
if %errorlevel%==0 (
    set MYSQL_CMD=mysql
) else (
    REM Try common MySQL installation paths
    if exist "C:\xampp\mysql\bin\mysql.exe" (
        set MYSQL_CMD=C:\xampp\mysql\bin\mysql.exe
    ) else if exist "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" (
        set MYSQL_CMD="C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe"
    ) else (
        echo MySQL not found in PATH or common locations.
        echo Please ensure MySQL is installed and in your PATH.
        pause
        exit /b 1
    )
)

REM Prompt for database credentials
set /p DB_NAME=Enter database name (default: college_db): 
if "%DB_NAME%"=="" set DB_NAME=college_db

set /p DB_USER=Enter MySQL username (default: root): 
if "%DB_USER%"=="" set DB_USER=root

set /p DB_PASS=Enter MySQL password (press Enter if no password): 

echo.
echo Executing Full Name population script...
echo.

if "%DB_PASS%"=="" (
    %MYSQL_CMD% -u %DB_USER% %DB_NAME% < populate-full-name.sql
) else (
    %MYSQL_CMD% -u %DB_USER% -p%DB_PASS% %DB_NAME% < populate-full-name.sql
)

if %errorlevel%==0 (
    echo.
    echo Full Name column populated successfully!
    echo All existing students now have their full names in the format: [surname] [first_name] [father_name]
) else (
    echo.
    echo Error occurred while running the script.
    echo Please check your MySQL credentials and database name.
)

pause
