@echo off
echo ===================================
echo MySQL Password Finder
echo ===================================
echo.
echo Trying common MySQL passwords...
echo.

setlocal enabledelayedexpansion

:: Common MySQL passwords to try
set passwords[0]=
set passwords[1]=root
set passwords[2]=admin
set passwords[3]=password
set passwords[4]=mysql
set passwords[5]=123456

set /a index=0

:loop
if defined passwords[!index!] (
    echo Testing password: "!passwords[%index%]!"
    
    :: Update database.php with current password
    powershell -Command "(Get-Content 'C:\xampp\htdocs\medical record\config\database.php') -replace 'private \$password = \".*\";', 'private `$password = \"!passwords[%index%]!\";' | Set-Content 'C:\xampp\htdocs\medical record\config\database.php'"
    
    :: Test connection
    powershell -Command "try { Invoke-WebRequest -Uri 'http://localhost/medical%%20record/api/auth/check_session.php' -UseBasicParsing -ErrorAction Stop | Out-Null; Write-Host 'SUCCESS! Password is: !passwords[%index%]!' -ForegroundColor Green; exit 0 } catch { Write-Host 'Failed' -ForegroundColor Red }"
    
    if !errorlevel! equ 0 (
        echo.
        echo ===================================
        echo PASSWORD FOUND: !passwords[%index%]!
        echo ===================================
        pause
        exit /b 0
    )
    
    set /a index+=1
    goto loop
)

echo.
echo ===================================
echo None of the common passwords worked.
echo You need to manually find your MySQL password.
echo ===================================
echo.
echo To find your password:
echo 1. Check MySQL documentation or installation notes
echo 2. Try accessing phpMyAdmin: http://localhost/phpmyadmin
echo 3. Use the fix-database-connection.php tool
echo.
pause
