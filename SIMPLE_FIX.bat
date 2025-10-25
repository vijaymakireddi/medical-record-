@echo off
title Database Password Fix
color 0B

cls
echo.
echo ============================================
echo   MEDICAL RECORD SYSTEM - PASSWORD FIX
echo ============================================
echo.
echo The login button isn't working because the
echo database password is incorrect.
echo.
echo Let's fix it now!
echo.
echo ============================================
echo.
echo Please enter your MySQL root password:
echo (Common passwords: leave empty, root, admin)
echo.
set /p mysql_password="Password: "

echo.
echo Testing connection...

REM Create a PHP test script
(
echo ^<?php
echo $host = 'localhost';
echo $user = 'root';
echo $pass = '%mysql_password%';
echo try {
echo     $conn = new PDO^("mysql:host=$host", $user, $pass^);
echo     $conn-^>setAttribute^(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION^);
echo     echo "SUCCESS";
echo     
echo     // Create database if not exists
echo     $conn-^>exec^("CREATE DATABASE IF NOT EXISTS medical_record_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"^);
echo     
echo     // Update config file
echo     $config = '^<?php' . PHP_EOL;
echo     $config .= '// Database Configuration for XAMPP' . PHP_EOL . PHP_EOL;
echo     $config .= 'class Database {' . PHP_EOL;
echo     $config .= '    private $host = "localhost";' . PHP_EOL;
echo     $config .= '    private $db_name = "medical_record_system";' . PHP_EOL;
echo     $config .= '    private $username = "root";' . PHP_EOL;
echo     $config .= '    private $password = "' . addslashes^($pass^) . '";' . PHP_EOL;
echo     $config .= '    public $conn;' . PHP_EOL . PHP_EOL;
echo     $config .= '    public function getConnection^(^) {' . PHP_EOL;
echo     $config .= '        $this-^>conn = null;' . PHP_EOL . PHP_EOL;
echo     $config .= '        try {' . PHP_EOL;
echo     $config .= '            $this-^>conn = new PDO^(' . PHP_EOL;
echo     $config .= '                "mysql:host=" . $this-^>host . ";dbname=" . $this-^>db_name,' . PHP_EOL;
echo     $config .= '                $this-^>username,' . PHP_EOL;
echo     $config .= '                $this-^>password' . PHP_EOL;
echo     $config .= '            ^);' . PHP_EOL;
echo     $config .= '            $this-^>conn-^>setAttribute^(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION^);' . PHP_EOL;
echo     $config .= '            $this-^>conn-^>setAttribute^(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC^);' . PHP_EOL;
echo     $config .= '            $this-^>conn-^>exec^("set names utf8"^);' . PHP_EOL;
echo     $config .= '        } catch^(PDOException $exception^) {' . PHP_EOL;
echo     $config .= '            echo "Connection error: " . $exception-^>getMessage^(^);' . PHP_EOL;
echo     $config .= '        }' . PHP_EOL . PHP_EOL;
echo     $config .= '        return $this-^>conn;' . PHP_EOL;
echo     $config .= '    }' . PHP_EOL;
echo     $config .= '}' . PHP_EOL;
echo     $config .= '?^>';
echo     
echo     file_put_contents^('C:/xampp/htdocs/medical record/config/database.php', $config^);
echo     file_put_contents^('C:/Users/DELL/Desktop/medical record/config/database.php', $config^);
echo     
echo } catch ^(PDOException $e^) {
echo     echo "FAILED: " . $e-^>getMessage^(^);
echo }
echo ?^>
) > test_pwd.php

php test_pwd.php > result.txt 2>&1

findstr /C:"SUCCESS" result.txt >nul
if %errorlevel%==0 (
    echo.
    echo ============================================
    echo           CONNECTION SUCCESSFUL!
    echo ============================================
    echo.
    echo Configuration files updated!
    echo.
    echo Now importing database schema...
    
    php -r "$conn = new PDO('mysql:host=localhost;dbname=medical_record_system', 'root', '%mysql_password%'); $sql = file_get_contents('database/medical_records.sql'); $conn->exec($sql); echo 'Database imported!';"
    
    echo.
    echo ============================================
    echo              ALL DONE!
    echo ============================================
    echo.
    echo Your login button should work now!
    echo.
    echo Default credentials:
    echo   Username: admin
    echo   Password: admin123
    echo.
    echo Opening login page...
    start http://localhost/medical%%20record/index.html
    
) else (
    echo.
    echo ============================================
    echo         CONNECTION FAILED
    echo ============================================
    echo.
    type result.txt
    echo.
    echo Please try again with the correct password.
    echo.
)

del test_pwd.php 2>nul
del result.txt 2>nul

echo.
pause
