@echo off
title Medical Record System - Quick Fix
color 0A

:menu
cls
echo.
echo ================================================
echo    MEDICAL RECORD SYSTEM - QUICK FIX TOOL
echo ================================================
echo.
echo Current Issue: Cannot connect to database
echo Error: MySQL password is incorrect
echo.
echo ================================================
echo.
echo Please choose an option:
echo.
echo 1. Open Password Fix Tool (Browser)
echo 2. Open phpMyAdmin (Find Password)
echo 3. Open Test Database Connection
echo 4. Copy Updated Config to XAMPP
echo 5. View Solution Guide
echo 6. Exit
echo.
echo ================================================
echo.
set /p choice="Enter your choice (1-6): "

if "%choice%"=="1" goto fix_tool
if "%choice%"=="2" goto phpmyadmin
if "%choice%"=="3" goto test_db
if "%choice%"=="4" goto copy_config
if "%choice%"=="5" goto view_guide
if "%choice%"=="6" goto end

echo Invalid choice! Please try again.
timeout /t 2 >nul
goto menu

:fix_tool
echo.
echo Opening Password Fix Tool...
start http://localhost/medical%%20record/fix-database-connection.php
timeout /t 2 >nul
goto menu

:phpmyadmin
echo.
echo Opening phpMyAdmin...
echo Try logging in with:
echo   Username: root
echo   Password: (try empty, root, admin, or password)
start http://localhost/phpmyadmin
timeout /t 2 >nul
goto menu

:test_db
echo.
echo Opening Database Connection Test...
start http://localhost/medical%%20record/test-database-connection.php
timeout /t 2 >nul
goto menu

:copy_config
echo.
echo Copying configuration from Desktop to XAMPP...
powershell -ExecutionPolicy Bypass -File "c:\Users\DELL\Desktop\medical record\update-xampp-config.ps1"
goto menu

:view_guide
echo.
echo Opening Solution Guide...
start "" "c:\Users\DELL\Desktop\medical record\MYSQL_PASSWORD_SOLUTION.md"
timeout /t 2 >nul
goto menu

:end
echo.
echo Thank you for using Quick Fix Tool!
echo.
pause
exit
