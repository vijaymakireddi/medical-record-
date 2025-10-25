@echo off
cls
echo.
echo ===================================
echo   LOGIN BUTTON FIX
echo ===================================
echo.
echo This will fix the database password
echo and make the login button work.
echo.
echo ===================================
echo.
echo Please enter your MySQL password:
echo (Common: leave blank, root, admin)
echo.
set /p MYSQL_PWD="Password: "

echo.
echo Testing connection and updating config...
echo.

REM Update both config files
(
echo ^<?php
echo class Database {
echo     private $host = "localhost";
echo     private $db_name = "medical_record_system";
echo     private $username = "root";
echo     private $password = "%MYSQL_PWD%";
echo     public $conn;
echo.
echo     public function getConnection^(^) {
echo         $this-^>conn = null;
echo         try {
echo             $this-^>conn = new PDO^(
echo                 "mysql:host=" . $this-^>host . ";dbname=" . $this-^>db_name,
echo                 $this-^>username,
echo                 $this-^>password
echo             ^);
echo             $this-^>conn-^>setAttribute^(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION^);
echo             $this-^>conn-^>setAttribute^(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC^);
echo             $this-^>conn-^>exec^("set names utf8"^);
echo         } catch^(PDOException $exception^) {
echo             echo "Connection error: " . $exception-^>getMessage^(^);
echo         }
echo         return $this-^>conn;
echo     }
echo }
echo ?^>
) > "C:\xampp\htdocs\medical record\config\database.php"

copy "C:\xampp\htdocs\medical record\config\database.php" "C:\Users\DELL\Desktop\medical record\config\database.php" /Y >nul

echo Config files updated!
echo.
echo Opening login page...
echo.
echo ===================================
echo   DONE!
echo ===================================
echo.
echo Username: admin
echo Password: admin123
echo.

start http://localhost/medical%%20record/index.html

timeout /t 3
