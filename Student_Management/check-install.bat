@echo off
REM Student Management System - Quick Verifier
REM This script checks if everything is installed correctly

echo.
echo ====================================================
echo   Student Management System - Quick Checker
echo ====================================================
echo.

REM Check if XAMPP is installed
echo [1/5] Checking XAMPP installation...
if exist "C:\xampp" (
    echo     ✓ XAMPP found at C:\xampp
) else (
    echo     ✗ XAMPP not found at C:\xampp
    echo     Please install XAMPP first!
    pause
    exit /b
)

REM Check if htdocs exists
echo [2/5] Checking htdocs folder...
if exist "C:\xampp\htdocs" (
    echo     ✓ htdocs folder found
) else (
    echo     ✗ htdocs folder not found
    pause
    exit /b
)

REM Check if project files exist
echo [3/5] Checking project files...
if exist "C:\xampp\htdocs\Student_Management" (
    echo     ✓ Student_Management folder found
) else (
    echo     ✗ Student_Management folder not found
    echo     Copy it to C:\xampp\htdocs\
    pause
    exit /b
)

REM Check if config.php exists
echo [4/5] Checking configuration file...
if exist "C:\xampp\htdocs\Student_Management\config.php" (
    echo     ✓ config.php found
) else (
    echo     ✗ config.php not found
    pause
    exit /b
)

REM Check if database.sql exists
echo [5/5] Checking database file...
if exist "C:\xampp\htdocs\Student_Management\database.sql" (
    echo     ✓ database.sql found
) else (
    echo     ✗ database.sql not found
    pause
    exit /b
)

echo.
echo ====================================================
echo   ✓ All files are in place!
echo ====================================================
echo.
echo Next steps:
echo   1. Open XAMPP Control Panel
echo   2. Start Apache
echo   3. Start MySQL
echo   4. Wait for both to show "Running"
echo   5. Open in browser: http://localhost/Student_Management/test.php
echo.
pause
