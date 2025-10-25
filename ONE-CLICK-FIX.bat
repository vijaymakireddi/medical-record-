@echo off
title Medical Record System - One-Click Fix
color 0E

cls
echo.
echo ========================================================
echo     MEDICAL RECORD SYSTEM - ONE-CLICK FIX
echo ========================================================
echo.
echo This will automatically fix your database connection
echo and make the login button work.
echo.
echo ========================================================
echo.
pause

echo.
echo [1/4] Opening Database Setup Tool...
echo.
start http://localhost/medical%%20record/setup-database.php
timeout /t 3 >nul

echo.
echo [2/4] Waiting for you to complete the setup...
echo.
echo INSTRUCTIONS:
echo - The setup page has opened in your browser
echo - Enter your MySQL password when prompted
echo - Common passwords: (empty), root, admin, password
echo - Click "Test Connection" until it succeeds
echo - The setup will auto-configure everything
echo.
echo Press any key AFTER you complete the browser setup...
pause >nul

echo.
echo [3/4] Copying updated files to XAMPP...
powershell -ExecutionPolicy Bypass -Command "$source = 'c:\Users\DELL\Desktop\medical record'; $dest = 'C:\xampp\htdocs\medical record'; Copy-Item -Path \"$source\*\" -Destination $dest -Recurse -Force; Write-Host 'Files synchronized!' -ForegroundColor Green"

echo.
echo [4/4] Opening Login Page...
timeout /t 2 >nul
start http://localhost/medical%%20record/index.html

echo.
echo ========================================================
echo                  SETUP COMPLETE!
echo ========================================================
echo.
echo Your Medical Record System is now ready!
echo.
echo Default Login Credentials:
echo   Username: admin
echo   Password: admin123
echo.
echo If login still doesn't work:
echo   1. Make sure you completed the database setup
echo   2. Try refreshing the login page (F5)
echo   3. Check browser console (F12) for errors
echo.
echo ========================================================
echo.
pause
