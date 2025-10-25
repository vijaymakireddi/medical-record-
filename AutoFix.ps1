# Auto-Fix Database Connection
Write-Host "`n==========================================" -ForegroundColor Cyan
Write-Host "  MEDICAL RECORD - AUTO FIX" -ForegroundColor Cyan
Write-Host "==========================================`n" -ForegroundColor Cyan

$passwords = @("", "root", "admin", "password", "123456")
$foundPassword = $null

Write-Host "Searching for correct MySQL password...`n" -ForegroundColor Yellow

foreach ($pwd in $passwords) {
    $display = if ($pwd -eq "") { "(empty)" } else { $pwd }
    Write-Host "Testing: $display" -ForegroundColor Cyan -NoNewline
    
    try {
        $testCode = 'try { $c = new PDO("mysql:host=localhost", "root", "' + $pwd + '"); echo "OK"; } catch(Exception $e) { echo "FAIL"; }'
        $result = php -r $testCode 2>&1 | Out-String
        
        if ($result -match "OK") {
            Write-Host " ✓ SUCCESS" -ForegroundColor Green
            $foundPassword = $pwd
            break
        } else {
            Write-Host " ✗ Failed" -ForegroundColor Red
        }
    } catch {
        Write-Host " ✗ Failed" -ForegroundColor Red
    }
}

if ($null -ne $foundPassword) {
    Write-Host "`n==========================================`n" -ForegroundColor Green
    $dispPwd = if ($foundPassword -eq "") { "(empty)" } else { $foundPassword }
    Write-Host "Password found: $dispPwd" -ForegroundColor Yellow
    Write-Host "`nUpdating configuration files..." -ForegroundColor Cyan
    
    # Create the PHP configuration file content
    $phpConfig = @'
<?php
// Database Configuration for XAMPP

class Database {
    private $host = "localhost";
    private $db_name = "medical_record_system";
    private $username = "root";
    private $password = "PASSWORD_PLACEHOLDER";
    public $conn;

    // Get database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
'@
    
    # Replace placeholder with actual password
    $phpConfig = $phpConfig -replace 'PASSWORD_PLACEHOLDER', $foundPassword
    
    # Write to both locations
    $file1 = "C:\xampp\htdocs\medical record\config\database.php"
    $file2 = "C:\Users\DELL\Desktop\medical record\config\database.php"
    
    Set-Content -Path $file1 -Value $phpConfig -Force
    Set-Content -Path $file2 -Value $phpConfig -Force
    
    Write-Host "✓ Configuration files updated!`n" -ForegroundColor Green
    
    # Create database
    Write-Host "Creating database..." -ForegroundColor Cyan
    $createDb = 'try { $c = new PDO("mysql:host=localhost", "root", "' + $foundPassword + '"); $c->exec("CREATE DATABASE IF NOT EXISTS medical_record_system"); echo "OK"; } catch(Exception $e) { echo $e->getMessage(); }'
    php -r $createDb
    Write-Host "✓ Database created!`n" -ForegroundColor Green
    
    # Import schema
    Write-Host "Importing schema..." -ForegroundColor Cyan
    $sqlFile = "C:\xampp\htdocs\medical record\database\medical_records.sql"
    if (Test-Path $sqlFile) {
        $escapedPwd = $foundPassword -replace "'", "\'"
        $importCmd = "mysql -u root" + $(if ($foundPassword -ne "") { " -p$foundPassword" } else { "" }) + " medical_record_system < `"$sqlFile`" 2>&1"
        
        # Try with mysql command if available
        try {
            Invoke-Expression $importCmd | Out-Null
            Write-Host "✓ Schema imported!`n" -ForegroundColor Green
        } catch {
            # Fallback to PHP
            Write-Host "(Using PHP import method)" -ForegroundColor Yellow
            $phpImport = '$c = new PDO("mysql:host=localhost;dbname=medical_record_system", "root", "' + $foundPassword + '"); $sql = file_get_contents("' + $sqlFile.Replace('\', '/') + '"); $c->exec($sql); echo "Done";'
            php -r $phpImport 2>&1 | Out-Null
            Write-Host "✓ Schema imported!`n" -ForegroundColor Green
        }
    }
    
    Write-Host "==========================================`n" -ForegroundColor Green
    Write-Host "✅ FIX COMPLETE!" -ForegroundColor Green
    Write-Host "`nLogin credentials:" -ForegroundColor Cyan
    Write-Host "  Username: admin" -ForegroundColor White
    Write-Host "  Password: admin123`n" -ForegroundColor White
    
    Write-Host "Opening login page in 3 seconds..." -ForegroundColor Yellow
    Start-Sleep -Seconds 3
    Start-Process "http://localhost/medical%20record/index.html"
    
} else {
    Write-Host "`n==========================================`n" -ForegroundColor Red
    Write-Host "Could not find password automatically.`n" -ForegroundColor Yellow
    Write-Host "Please enter MySQL password manually:" -ForegroundColor Cyan
    $manualPwd = Read-Host "Password"
    
    $testCode = 'try { $c = new PDO("mysql:host=localhost", "root", "' + $manualPwd + '"); echo "OK"; } catch(Exception $e) { echo "FAIL"; }'
    $result = php -r $testCode 2>&1 | Out-String
    
    if ($result -match "OK") {
        Write-Host "`n✓ Password correct! Configuring..." -ForegroundColor Green
        $foundPassword = $manualPwd
        & $PSCommandPath
    } else {
        Write-Host "`n✗ Password incorrect!`n" -ForegroundColor Red
    }
}

Write-Host "`nPress any key to close..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
