Write-Host ""
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "   DATABASE PASSWORD FIX" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# Test common passwords
$testPasswords = @("", "root", "admin", "password")
$workingPassword = $null

Write-Host "Testing common passwords..." -ForegroundColor Yellow
foreach ($pwd in $testPasswords) {
    $display = if ($pwd -eq "") { "(blank)" } else { $pwd }
    Write-Host "  Testing: $display" -ForegroundColor Cyan -NoNewline
    
    $phpTest = "try { new PDO('mysql:host=localhost', 'root', '$pwd'); echo 'OK'; } catch(Exception `$e) { }"
    $result = php -r $phpTest 2>&1 | Out-String
    
    if ($result -match "OK") {
        Write-Host " SUCCESS!" -ForegroundColor Green
        $workingPassword = $pwd
        break
    } else {
        Write-Host " No" -ForegroundColor Red
    }
}

if ($null -eq $workingPassword) {
    Write-Host ""
    Write-Host "None worked. Please enter MySQL password:" -ForegroundColor Yellow
    $workingPassword = Read-Host "Password"
}

Write-Host ""
Write-Host "Using password: " -NoNewline
Write-Host $(if ($workingPassword -eq "") { "(blank)" } else { $workingPassword }) -ForegroundColor Yellow

# Update config files
$configPHP = @"
<?php
class Database {
    private `$host = "localhost";
    private `$db_name = "medical_record_system";
    private `$username = "root";
    private `$password = "$workingPassword";
    public `$conn;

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

Write-Host ""
Write-Host "Updating config files..." -ForegroundColor Cyan
Set-Content -Path "C:\xampp\htdocs\medical record\config\database.php" -Value $configPHP
Set-Content -Path "C:\Users\DELL\Desktop\medical record\config\database.php" -Value $configPHP
Write-Host "  Done!" -ForegroundColor Green

Write-Host ""
Write-Host "Creating database..." -ForegroundColor Cyan
$createDB = "try { `$c = new PDO('mysql:host=localhost', 'root', '$workingPassword'); `$c->exec('CREATE DATABASE IF NOT EXISTS medical_record_system'); echo 'OK'; } catch(Exception `$e) { echo `$e->getMessage(); }"
$result = php -r $createDB
Write-Host "  $result" -ForegroundColor Green

Write-Host ""
Write-Host "=====================================" -ForegroundColor Green
Write-Host "   FIX COMPLETE!" -ForegroundColor Green
Write-Host "=====================================" -ForegroundColor Green
Write-Host ""
Write-Host "Login with:" -ForegroundColor Cyan
Write-Host "  Username: admin" -ForegroundColor White
Write-Host "  Password: admin123" -ForegroundColor White
Write-Host ""

Start-Sleep -Seconds 2
Start-Process "http://localhost/medical%20record/index.html"
Write-Host "Login page opened. Press any key..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
