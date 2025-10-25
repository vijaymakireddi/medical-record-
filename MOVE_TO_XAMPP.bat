@echo off
echo ========================================
echo Medical Record System - Move to XAMPP
echo ========================================
echo.
echo This script will copy your project to the correct location.
echo.
echo From: C:\Users\DELL\Desktop\medical record
echo To:   C:\xampp\htdocs\medical record
echo.
echo Press any key to start copying...
pause > nul

echo.
echo Copying files to XAMPP directory...
echo.

xcopy "C:\Users\DELL\Desktop\medical record" "C:\xampp\htdocs\medical record\" /E /I /H /Y

echo.
echo ========================================
echo Copy Complete!
echo ========================================
echo.
echo Your project is now at: C:\xampp\htdocs\medical record\
echo.
echo NEXT STEPS:
echo 1. Start Apache in XAMPP (click Start, wait for GREEN)
echo 2. Start MySQL in XAMPP (click Start, wait for GREEN)
echo 3. Import database in phpMyAdmin
echo 4. Open: http://localhost/medical%%20record/
echo.
echo Press any key to exit...
pause > nul
