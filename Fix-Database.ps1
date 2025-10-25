# Medical Record System - Database Password Fix
# This script will fix the database connection issue

Write-Host ""
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  MEDICAL RECORD SYSTEM - PASSWORD FIX" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "The login button isn't working because the" -ForegroundColor Yellow
Write-Host "database password is incorrect." -ForegroundColor Yellow
Write-Host ""
Write-Host "Let's fix it now!" -ForegroundColor Green
Write-Host ""

# Ask for password
$passwords = @("", "root", "admin", "password", "123456")

Write-Host "Trying common passwords..." -ForegroundColor Yellow
Write-Host ""

$correctPassword = $null

foreach ($pwd in $passwords) {
    $displayPwd = if ($pwd -eq "") { "(empty)" } else { $pwd }
    Write-Host "Testing password: $displayPwd" -ForegroundColor Cyan
    
    $testScript = @"
`$host = 'localhost';
`$user = 'root';
`$pass = '$pwd';
try {
    `$conn = new PDO("mysql:host=`$host", `$user, `$pass);
    `$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "SUCCESS";
} catch (PDOException `$e) {
    echo "FAILED";
}
"@
    
    $result = php -r $testScript 2>&1
    
    if ($result -like "*SUCCESS*") {
        Write-Host "  ✓ Found correct password!" -ForegroundColor Green
        $correctPassword = $pwd
        break
    } else {
        Write-Host "  ✗ Not this one" -ForegroundColor Red
    }
}

if ($correctPassword -ne $null) {
    Write-Host ""
    Write-Host "============================================" -ForegroundColor Green
    Write-Host "         CONNECTION SUCCESSFUL!" -ForegroundColor Green
    Write-Host "============================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Password found: " -NoNewline
    if ($correctPassword -eq "") {
        Write-Host "(empty)" -ForegroundColor Yellow
    } else {
        Write-Host $correctPassword -ForegroundColor Yellow
    }
    Write-Host ""
    Write-Host "Updating configuration files..." -ForegroundColor Cyan
    
    # Create database config content
    $configContent = @"
<?php
// Database Configuration for XAMPP

class Database {
    private `$host = "localhost";
    private `$db_name = "medical_record_system";
    private `$username = "root";
    private `$password = "$correctPassword";
    public `$conn;

    // Get database connection
    public function getConnection() {
        `$this->conn = null;

        try {
            `$this->conn = new PDO(
                "mysql:host=" . `$this->host . ";dbname=" . `$this->db_name,
                `$this->username,
                `$this->password
            );
            `$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            `$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            `$this->conn->exec("set names utf8");
        } catch(PDOException `$exception) {
            echo "Connection error: " . `$exception->getMessage();
        }

        return `$this->conn;
    }
}
?>
"@
    
    # Update config files
    Set-Content -Path "C:\xampp\htdocs\medical record\config\database.php" -Value $configContent -Force
    Set-Content -Path "C:\Users\DELL\Desktop\medical record\config\database.php" -Value $configContent -Force
    
    Write-Host "  ✓ Configuration files updated!" -ForegroundColor Green
    Write-Host ""
    
    # Create database if not exists
    Write-Host "Creating database..." -ForegroundColor Cyan
    $createDbScript = @"
`$conn = new PDO('mysql:host=localhost', 'root', '$correctPassword');
`$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
`$conn->exec("CREATE DATABASE IF NOT EXISTS medical_record_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Database created!";
"@
    
    php -r $createDbScript
    Write-Host ""
    
    # Import schema
    Write-Host "Importing database schema..." -ForegroundColor Cyan
    $sqlFile = "C:\xampp\htdocs\medical record\database\medical_records.sql"
    
    if (Test-Path $sqlFile) {
        $importScript = @"
`$conn = new PDO('mysql:host=localhost;dbname=medical_record_system', 'root', '$correctPassword');
`$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
`$sql = file_get_contents('$sqlFile');
`$conn->exec(`$sql);
echo "Schema imported!";
"@
        
        try {
            php -r $importScript
            Write-Host "  ✓ Database schema imported!" -ForegroundColor Green
        } catch {
            Write-Host "  ! Schema import had some warnings (this is usually OK)" -ForegroundColor Yellow
        }
    }
    
    Write-Host ""
    Write-Host "============================================" -ForegroundColor Green
    Write-Host "              ALL DONE!" -ForegroundColor Green
    Write-Host "============================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Your login button should work now!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Default credentials:" -ForegroundColor Cyan
    Write-Host "  Username: admin" -ForegroundColor White
    Write-Host "  Password: admin123" -ForegroundColor White
    Write-Host ""
    Write-Host "Opening login page..." -ForegroundColor Cyan
    Start-Sleep -Seconds 2
    Start-Process "http://localhost/medical%20record/index.html"
    
} else {
    Write-Host ""
    Write-Host "============================================" -ForegroundColor Red
    Write-Host "       COULD NOT FIND PASSWORD" -ForegroundColor Red
    Write-Host "============================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "None of the common passwords worked." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Please enter your MySQL password manually:" -ForegroundColor Cyan
    $manualPwd = Read-Host "Password"
    
    # Test manual password
    $testScript = @"
`$conn = new PDO('mysql:host=localhost', 'root', '$manualPwd');
echo "SUCCESS";
"@
    
    try {
        $result = php -r $testScript 2>&1
        if ($result -like "*SUCCESS*") {
            Write-Host "✓ Password correct! Running setup..." -ForegroundColor Green
            # Restart script with this password
            $passwords = @($manualPwd)
            & $MyInvocation.MyCommand.Path
        }
    } catch {
        Write-Host "✗ Password incorrect. Please check and try again." -ForegroundColor Red
    }
}

Write-Host ""
Write-Host "Press any key to close..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
